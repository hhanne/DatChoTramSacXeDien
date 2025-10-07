<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TramSac;
use App\Models\DatCho;

class DatChoController extends Controller
{
    // Trang chủ: chỉ hiển thị lựa chọn
    public function index()
    {
        return view('home');
    }

    // Hiển thị danh sách trạm để đặt chỗ
    public function datChoForm()
    {
        $trams = TramSac::all();
        return view('datcho', compact('trams'));
    }

    // Lưu đặt chỗ
    public function datCho(Request $request)
    {
        DatCho::create([
            'user_id' => Auth::id(),
            'tram_sac_id' => $request->tram_sac_id,
            'ngaydat' => now()->toDateString(),
            'timebatdau' => $request->timebatdau,
            'timeketthuc' => $request->timeketthuc,
            'trangthai' => 'Đang chờ',
        ]);

        return redirect()->route('lichsu')->with('success', 'Đặt chỗ thành công!');
    }

    // Lịch sử đặt chỗ
    public function lichSu()
    {
       $lichsu = DatCho::where('user_id', Auth::id())
                ->with('tramSac')
                ->orderByDesc('ngaydat') // ✅ sắp xếp theo cột có sẵn
                ->get();


        return view('lichsu', compact('lichsu'));
    }

        public function layCongSac($tram_id)
        {
            $congsac = \App\Models\CongSac::where('tramsac_id', $tram_id)->get();
            return response()->json($congsac);
        }


}
