<table border="1">

    <tr>
        <th>ID</th>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Amount</th>
        <th>Action</th>
    </tr>

    @foreach($data as $row)

    <tr>

        <td>{{ $row->id }}</td>

        <td>{{ $row->sender_name }}</td>

        <td>{{ $row->receiver_name }}</td>

        <td>{{ $row->amount }}</td>

        <td>

            <a href="/remittance/edit/{{ $row->id }}">
                Edit
            </a>

            <a href="/remittance/delete/{{ $row->id }}">
                Delete
            </a>

        </td>

    </tr>

    @endforeach
</table>