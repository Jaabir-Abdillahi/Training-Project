<form method="POST" action="/remittance/store">

    @csrf

    <input type="text" name="sender_name" placeholder="Sender Name">

    <input type="text" name="receiver_name" placeholder="Receiver Name">

    <input type="text" name="phone_number" placeholder="Phone Number">

    <input type="number" name="amount" placeholder="Amount">

    <select name="status">
        <option>Pending</option>
        <option>Completed</option>
    </select>

    <input type="date" name="transfer_date">

    <textarea name="notes"></textarea>

    <button type="submit">
        Save
    </button>

</form>
