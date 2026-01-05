<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequest;
use App\Models\PurchaseOrder;
use App\Models\Product;
use Illuminate\Http\Request;

// تأكد أن Controller يورث من Base Controller
class PurchaseRequestController extends Controller
{
    // عرض جميع طلبات الشراء
    public function index()
    {
        $purchaseRequests = PurchaseRequest::with('product')->get();
        return view('purchase_requests.index', compact('purchaseRequests'));
    }

    // عرض form إنشاء PR
    public function create()
    {
        $products = Product::all();
        return view('purchase_requests.create', compact('products'));
    }

    // تخزين PR جديد
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        PurchaseRequest::create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'status' => 'draft',
        ]);

        return redirect()->route('purchase-requests.index')
                         ->with('success', 'تم إنشاء الطلب بنجاح');
    }

    // إرسال PR للموافقة
    public function submit(Request $request, $id)
    {
        $pr = PurchaseRequest::findOrFail($id);

        if ($pr->status !== 'draft') {
            return back()->with('error', 'غير الطلبات في حالة draft يمكن إرسالها');
        }

        $pr->update(['status' => 'submitted']);

        return redirect()->route('purchase-requests.index')
                         ->with('success', 'تم إرسال الطلب للموافقة');
    }

    // Validation ديال PR و إنشاء PO
    public function validatePR(Request $request, $id)
    {
        $pr = PurchaseRequest::with('product')->findOrFail($id);

        if ($pr->status !== 'submitted') {
            return back()->with('error', 'غير الطلبات المرسلة يمكن التحقق منها');
        }

        $pr->update(['status' => 'validated']);

        // إنشاء PO تلقائي
        PurchaseOrder::create([
            'order_number' => 'PO-' . now()->year . '-' . str_pad($pr->id, 4, '0', STR_PAD_LEFT),
            'purchase_request_id' => $pr->id,
            'total_amount' => $pr->product->unit_price * $pr->quantity,
        ]);

        return redirect()->route('purchase-requests.index')
            ->with('success', 'تم التحقق من الطلب وإنشاء أمر الشراء بنجاح');
    }
}
