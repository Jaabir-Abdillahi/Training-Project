<form method="POST" action="/remittance/update">

    @csrf

    <input type="hidden" name="id" value="{{ $row->id }}">

    <input type="text"
           name="sender_name"
           value="{{ $row->sender_name }}">

    <input type="text"
           name="receiver_name"
           value="{{ $row->receiver_name }}">

    <button type="submit">
        Update
    </button>

</form>
