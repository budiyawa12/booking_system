<article id="book_list">
    <section>
        <h2 class="major">Booking List</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th class="text-center">Jam Booking</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($book as $item)
                    <tr>
                        <td>{{ date('d-m-yy', strtotime($item->date)) }}</td>
                        <td class="text-center">
                                        @foreach ($item->timeSlots as $slot)
                                            <span class="badge bg-info text-dark">{{ $slot->name }}</span>
                                        @endforeach
                                    </td>
                        <td class="text-end">
                            @if($item->status == '0')
                                <span class="badge bg-primary p-2" style="font-size: 0.8rem">Booked</span>
                                @else
                                <span class="badge bg-danger p-2" style="font-size: 0.8rem">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {!! $book->links() !!}
            </div>
        </div>
    </section>
</article>