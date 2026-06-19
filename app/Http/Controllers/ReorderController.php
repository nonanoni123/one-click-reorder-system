<?php

namespace App\Http\Controllers;

use App\Contracts\ReorderServiceInterface;
use App\Http\Requests\ConfirmReorderRequest;
use App\Models\Product;
use App\Models\ReorderHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReorderController extends Controller
{
    public function __construct(private ReorderServiceInterface $reorderService) {}

    public function __invoke(Product $product): View
    {
        abort_unless(
            $this->reorderService->isReorderRequired($product),
            400,
            'Stok produk masih mencukupi, pemesanan ulang tidak diperlukan.'
        );

        $whatsappUrl = $this->reorderService->recordAndGenerateUrl($product, auth()->user());

        return view('reorders.redirect', compact('whatsappUrl'));
    }

    public function index(Request $request): View
    {
        $histories = ReorderHistory::with('product', 'supplier', 'user')
            ->when($request->search, fn ($q, $search) => $q
                ->whereHas('product', fn ($q) => $q->where('name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(20);

        return view('reorders.index', compact('histories'));
    }

    public function confirm(ConfirmReorderRequest $request, ReorderHistory $reorderHistory): RedirectResponse
    {
        $this->reorderService->confirmReorder($reorderHistory, $request->integer('quantity_ordered'));

        session()->flash('success', $reorderHistory->quantity_ordered
            ? "Pesanan dikonfirmasi. Stok {$reorderHistory->product->name} bertambah {$reorderHistory->quantity_ordered} unit."
            : 'Pesanan ulang telah dikonfirmasi.');

        return redirect()->route('reorders.index');
    }
}
