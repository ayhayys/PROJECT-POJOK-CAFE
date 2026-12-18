<form action="{{ route('cashier.reservations.updateStatus', $res->id) }}" method="POST">
    @csrf
    <select name="status" onchange="this.form.submit()"
            class="bg-darkBg border border-borderDark rounded px-2 py-1 text-xs font-bold uppercase focus:outline-none focus:border-primary cursor-pointer
            {{ $res->status == 'pending' ? 'text-yellow-500' : '' }}
            {{ $res->status == 'confirmed' ? 'text-blue-500' : '' }}
            {{ $res->status == 'completed' ? 'text-green-500' : '' }}
            {{ $res->status == 'cancelled' ? 'text-red-500' : '' }}">
        <option value="pending" class="text-yellow-500" {{ $res->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="confirmed" class="text-blue-500" {{ $res->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
        <option value="completed" class="text-green-500" {{ $res->status == 'completed' ? 'selected' : '' }}>Completed</option>
        <option value="cancelled" class="text-red-500" {{ $res->status == 'cancelled' ? 'selected' : '' }}>Canceled</option>
    </select>
</form>
