
@extends('layouts.app')

@section('title', 'المنتجات')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-white">المنتجات</h1>
        <p class="mt-2 text-sm text-neutral-400">إدارة ومتابعة منتجات المخزن.</p>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="flex flex-wrap items-center gap-3">

        <a href="{{ route('products.archived') }}"
           class="rounded-xl border border-neutral-700 bg-neutral-900 px-5 py-3 text-sm font-bold text-neutral-300 transition hover:bg-neutral-800">
            الأرشيف
        </a>

        <a href="{{ route('products.create') }}"
           class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-indigo-500">
            + إضافة منتج
        </a>

    </div>
    @endif
</div>

<div class="overflow-hidden rounded-2xl border border-neutral-800 bg-neutral-950">

    <div class="border-b border-neutral-800 px-6 py-4">
        <h2 class="font-bold text-white">قائمة المنتجات</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-right text-sm">

            <thead class="bg-neutral-900 text-neutral-400">
                <tr>
                    <th class="px-6 py-4">المنتج</th>
                    <th class="px-6 py-4">SKU</th>
                    <th class="px-6 py-4">التصنيف</th>
                    <th class="px-6 py-4">سعر الشراء</th>
                    <th class="px-6 py-4">سعر البيع</th>
                    <th class="px-6 py-4">المخزون</th>
                    @if(auth()->user()->role === 'admin')
                    <th class="px-6 py-4">الإجراءات</th>
                    @endif
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-800">

                @forelse ($products as $product)

                    <tr class="transition hover:bg-neutral-900/60">

                        <td class="px-6 py-4 font-semibold text-white">
                            {{ $product->name }}
                        </td>

                        <td class="px-6 py-4 text-neutral-400">
                            {{ $product->sku }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ $product->category->name ?? 'بدون تصنيف' }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ number_format($product->purchase_price, 2) }}
                        </td>

                        <td class="px-6 py-4 text-neutral-300">
                            {{ number_format($product->selling_price, 2) }}
                        </td>

                        <td class="px-6 py-4">
                            @if ($product->current_stock <= $product->minimum_stock)
                                <span class="rounded-lg bg-rose-950 px-3 py-1 text-xs font-bold text-rose-400">
                                    {{ $product->current_stock }}
                                </span>
                            @else
                                <span class="rounded-lg bg-emerald-950 px-3 py-1 text-xs font-bold text-emerald-400">
                                    {{ $product->current_stock }}
                                </span>
                            @endif
                        </td>
                                   @if(auth()->user()->role === 'admin')
                                                
                                   <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="text-indigo-400 hover:text-indigo-300">
                                    عرض
                                </a>

                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="text-amber-400 hover:text-amber-300">
                                    تعديل
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('هل أنت متأكد من أرشفة هذا المنتج؟')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-rose-400 hover:text-rose-300">
                                        أرشفة
                                    </button>

                                </form>

                            </div>
                        </td>
                                    @endif
                        

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-neutral-500">
                            لا توجد منتجات حتى الآن.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="border-t border-neutral-800 px-6 py-4">
        {{ $products->links() }}
    </div>

</div>

@endsection
