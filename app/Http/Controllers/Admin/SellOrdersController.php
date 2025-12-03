<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserSellRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SellOrdersController extends Controller
{
    /**
     * Display all sell orders
     */
    public function index()
    {
        return view('admin.sell-orders.index', ['filter' => 'all']);
    }

    /**
     * Display pending sell orders
     */
    public function pending()
    {
        return view('admin.sell-orders.index', ['filter' => 'pending']);
    }

    /**
     * Display in-process sell orders
     */
    public function inProcess()
    {
        return view('admin.sell-orders.index', ['filter' => 'in process']);
    }

    /**
     * Get sell orders data for DataTable
     */
    public function getOrders(Request $request): JsonResponse
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");
        $columnIndex = $request->get("order")[0]["column"];
        $columnName = $request->get("columns")[$columnIndex]["data"];
        $columnSortOrder = $request->get("order")[0]["dir"];
        $searchValue = $request->get("search")["value"];
        $filter = $request->get("filter");

        $query = UserSellRequest::with([
            'brandModelPrice.brandModel.brand',
            'brandModelPrice.deviceCondition'
        ]);

        // Apply filter
        if ($filter && $filter !== 'all') {
            $query->where('status', $filter);
        }

        $totalRecords = $query->count();

        // Apply search filter
        $query->where(function($q) use ($searchValue) {
            $q->where('unique_id', 'like', '%' . $searchValue . '%')
              ->orWhere('email', 'like', '%' . $searchValue . '%')
              ->orWhere('first_name', 'like', '%' . $searchValue . '%')
              ->orWhere('last_name', 'like', '%' . $searchValue . '%')
              ->orWhere('phone', 'like', '%' . $searchValue . '%');
        });

        $totalRecordswithFilter = $query->count();

        $orders = $query->orderBy($columnName, $columnSortOrder)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data = [];
        foreach ($orders as $order) {
            $statusBadge = match($order->status) {
                'pending' => '<span class="badge bg-warning">Pending</span>',
                'in process' => '<span class="badge bg-info">In Process</span>',
                'completed' => '<span class="badge bg-success">Completed</span>',
                default => '<span class="badge bg-secondary">' . ucfirst($order->status) . '</span>'
            };

            $data[] = [
                'unique_id' => $order->unique_id,
                'customer' => $order->first_name && $order->last_name 
                    ? $order->first_name . ' ' . $order->last_name 
                    : $order->email,
                'device' => $order->brandModelPrice->brandModel->brand->name . ' ' . 
                            $order->brandModelPrice->brandModel->name,
                'condition' => $order->brandModelPrice->deviceCondition->name ?? 'N/A',
                'price' => '₹' . number_format($order->brandModelPrice->price, 2),
                'status' => $statusBadge,
                'created_at' => $order->created_at->format('M d, Y H:i'),
                'action' => '<button class="btn btn-sm btn-primary" onclick="viewOrder(\'' . $order->unique_id . '\')"><i class="bx bx-eye"></i> View</button>'
            ];
        }

        return response()->json([
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecordswithFilter,
            "data" => $data
        ]);
    }

    /**
     * Show sell order details
     */
    public function show($uniqueId)
    {
        $order = UserSellRequest::where('unique_id', $uniqueId)
            ->with([
                'brandModelPrice.brandModel.brand',
                'brandModelPrice.deviceCondition'
            ])
            ->firstOrFail();

        return view('admin.sell-orders.show', compact('order'));
    }
}
