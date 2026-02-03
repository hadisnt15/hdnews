<?php

namespace App\Http\Controllers;

use App\Models\Oitm;
use App\Models\Ordr;
use App\Models\Ordr1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesOrderController extends Controller
{
    public function create()
    {
        return view('so.so', [
            'title' => 'HDNews | Sales Order Page', 
            'titleHeader' => 'Sales Order Page',
            'items' => Oitm::get()//->paginate(6)->withQueryString()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'OrdrRefNum' => 'required|unique:ordr',
            'OrdrCrdCode' => 'required',
            'OrdrSlpCode' => 'required',
            'OrdrDocDate' => 'required',
            'items' => 'required|array|min:1',
            'items.*.ItmCode' => 'required',
            'items.*.Ordr1ItmQty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Ordr::create([
                'OrdrRefNum' => $request->OrdrRefNum,
                'OrdrCrdCode' => $request->OrdrCrdCode,
                'OrdrSlpCode' => $request->OrdrSlpCode,
                'OrdrDocDate' => $request->OrdrDocDate,
            ]);
            foreach ($request->items as $item) {
                Ordr1::create([
                    'OrdrId' => $order->id,
                    'ItmCode' => $item['ItmCode'],
                    'Ordr1ItmQty' => $item['Ordr1ItmQty'],
                ]);
            }

            DB::commit();
            return redirect()->back()->with('Success','sales order created!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to save order: ' . $e->getMessage()]);
        }
    }
}
