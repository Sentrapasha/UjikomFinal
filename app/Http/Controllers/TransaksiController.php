<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Barang;
use App\Models\Diskon;
use App\Models\DetailTransaksi;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'user', 'diskon'])->get();
        return view("home.transaksi.index", compact("transaksi"));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $barang = Barang::all();
        $user = User::all();
        $diskon = Diskon::where(function ($q) {
            $today = date('Y-m-d');
            $q->whereNull('valid_from')
            ->orWhere('valid_from', '<=', $today);
        })
        ->where(function ($q) {
            $today = date('Y-m-d');
            $q->whereNull('valid_until')
            ->orWhere('valid_until', '>=', $today);
        })
        ->get();


        return view("home.transaksi.create", compact("pelanggan", "barang", "user", "diskon"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idkamin' => 'required',
            'idpelanggan' => 'required',
            'tgl' => 'required|date',
            'idbarang' => 'required|array|min:1',
            'idbarang.*' => 'required',
            'qty' => 'required|array',
            'qty.*' => 'required|integer|min:1',
            'diskon_manual' => 'nullable|numeric|min:0|max:99',
            'iddiskon' => 'nullable|exists:diskons,iddiskon',
            'bayar' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // buat no_bon
            $last = Transaksi::orderBy('created_at', 'desc')->first();
            $nextNumber = $last ? intval(substr($last->no_bon, -4)) + 1 : 1;
            $no_bon = 'TRX' . date('Ymd') . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // itung total sebelum diskon
            $totalBeforeDiskon = 0;
            $items = [];
            foreach ($request->idbarang as $index => $idbarang) {
                $barang = Barang::find($idbarang);
                $qty = (int) ($request->qty[$index] ?? 1);
                $harga = $barang ? (float) $barang->harga : 0;

                $subtotal = $harga * $qty;

                $items[] = [
                    'idbarang' => $idbarang,
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ];

                $totalBeforeDiskon += $subtotal;
            }

            // ngecek masih berlaku nggak voucher
            $diskonVoucher = 0;
            $validVoucherId = null;
            if ($request->iddiskon) {
                $diskonModel = Diskon::find($request->iddiskon);
                if (!$diskonModel) {
                    DB::rollBack();
                    return back()->withErrors(['iddiskon' => 'Voucher tidak ditemukan.'])->withInput();
                }

                $today = date('Y-m-d');
                $fromOk = $diskonModel->valid_from === null || $diskonModel->valid_from <= $today;
                $untilOk = $diskonModel->valid_until === null || $diskonModel->valid_until >= $today;

                if (! $fromOk) {
                    DB::rollBack();
                    return back()->withErrors(['iddiskon' => 'Voucher belum aktif.'])->withInput();
                }

                if (! $untilOk) {
                    DB::rollBack();
                    return back()->withErrors(['iddiskon' => 'Voucher sudah kadaluarsa.'])->withInput();
                }

                $diskonVoucher = (float) $diskonModel->nilai;
                $validVoucherId = $diskonModel->iddiskon;
            }

            // diskon manual
            $diskonManual = (float) ($request->diskon_manual ?? 0);
            if ($diskonManual < 0) $diskonManual = 0;
            if ($diskonManual > 99) $diskonManual = 99;

            // total diskon maxnya 99
            $totalDiskonPercent = min(99, $diskonVoucher + $diskonManual);

            // Hitung total akhir
            $totalAfterDiskon = $totalBeforeDiskon - ($totalBeforeDiskon * $totalDiskonPercent / 100);
            $totalAfterDiskon = round($totalAfterDiskon, 2);

            // ngecek cukup ngga si bayarnya
            $bayar = (float) $request->bayar;
            if ($bayar < $totalAfterDiskon) {
                DB::rollBack();
                return back()->withErrors(['bayar' => 'Uang bayar kurang dari total akhir.'])->withInput();
            }

            // nyimpen transaksi
            $transaksi = Transaksi::create([
                'no_bon' => $no_bon,
                'idkamin' => $request->idkamin,
                'idpelanggan' => $request->idpelanggan,
                'tgl' => $request->tgl,
                'iddiskon' => $validVoucherId,
                'diskon_manual' => $diskonManual,
                'total' => $totalAfterDiskon,
                'bayar' => $bayar,
                'kembalian' => round($bayar - $totalAfterDiskon, 2),
            ]);

            // nyimpen detail sama update stok
            foreach ($items as $it) {
                $barang = Barang::find($it['idbarang']);
                $qty = $it['qty'];
                $harga = $it['harga'];
                $subtotal = $it['subtotal'];

                // ngurangin stok
                if ($barang && isset($barang->stok) && $barang->stok < $qty) {
                    DB::rollBack();
                    return back()
                        ->with('error', 'Stok ' . $barang->namabarang . ' tidak mencukupi.')
                        ->withInput();
                }

                DetailTransaksi::create([
                    'no_bon' => $transaksi->no_bon,
                    'idbarang' => $it['idbarang'],
                    'qty' => $qty,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                if ($barang && isset($barang->stok)) {
                    $barang->stok -= $qty;
                    $barang->save();
                }
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show($no_bon)
    {
        $transaksi = Transaksi::with(['pelanggan', 'user', 'diskon'])
                        ->where('no_bon', $no_bon)
                        ->firstOrFail();

        $detail = DetailTransaksi::with('barang')
                        ->where('no_bon', $no_bon)
                        ->get();

        return view('home.transaksi.show', compact('transaksi', 'detail'));
    }

    public function cetak($no_bon)
    {
        $transaksi = Transaksi::with(['detailTransaksi.barang', 'pelanggan'])
                        ->where('no_bon', $no_bon)
                        ->firstOrFail();

        return view('home.transaksi.cetak', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        //
    }
}
