
<div class="bg-gray-900 rounded-xl shadow-lg overflow-hidden">

    <div class="overflow-x-auto">
        <table class="w-full text-right text-sm text-gray-300">

            <thead class="bg-gray-800 text-gray-100">
                <tr>
                    @foreach ($columns as $column)
                        <th class="px-6 py-4 font-semibold whitespace-nowrap">
                            {{ $column['label'] }}
                        </th>
                    @endforeach

                    <th class="px-6 py-4 font-semibold">
                        الإجراءات
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">

                @forelse ($items as $item)
                    <tr class="hover:bg-gray-800 transition">

                        @foreach ($columns as $column)
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ data_get($item, $column['field']) ?? '-' }}
                            </td>
                        @endforeach

                        <td class="px-6 py-4">
                            <form action="{{ route($restoreRoute, $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('هل أنت متأكد من استرجاع هذا العنصر؟')">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
                                    استرجاع
                                </button>

                            </form>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}"
                            class="px-6 py-10 text-center text-gray-400">
                            لا توجد عناصر في الأرشيف حالياً.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
    </div>

    <div class="p-4">
        {{ $items->links() }}
    </div>

</div>
