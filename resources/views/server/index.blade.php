<input type="hidden" id="server_id">

<input type="text" id="name" placeholder="Server Name">

<input type="text" id="ip_address" placeholder="IP Address">

<input type="text" id="department" placeholder="Department">

<input type="date" id="purchased_at">

<button onclick="saveServer()">
    Save
</button>

<hr>

<div id="server_table"></div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

loadData();

function loadData()
{
    $.get('/server/list', function(data){

        let html = '';

        html += '<table border="1">';

        data.forEach(function(row){

            html += `
                <tr>

                    <td>${row.name}</td>

                    <td>${row.ip_address}</td>

                    <td>${row.department}</td>

                    <td>

                        <button onclick="editData(${row.id})">
                            Edit
                        </button>

                        <button onclick="deleteData(${row.id})">
                            Delete
                        </button>

                    </td>

                </tr>
            `;
        });

        html += '</table>';

        $('#server_table').html(html);

    });
}

function saveServer()
{
    $.post('/server/store', {

        _token: '{{ csrf_token() }}',

        name: $('#name').val(),

        ip_address: $('#ip_address').val(),

        department: $('#department').val(),

        purchased_at: $('#purchased_at').val()

    }, function(response){

        alert(response.message);

        loadData();

    });
}

function editData(id)
{
    $.get('/server/edit/' + id, function(data){

        $('#server_id').val(data.id);

        $('#name').val(data.name);

        $('#ip_address').val(data.ip_address);

        $('#department').val(data.department);

        $('#purchased_at').val(data.purchased_at);

    });
}

function deleteData(id)
{
    $.get('/server/delete/' + id, function(response){

        loadData();

    });
}

</script>
