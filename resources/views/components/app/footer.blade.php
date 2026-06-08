</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/script.js')}}"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function () {
    $('#msdatatable').DataTable({
        // dom: 'Bfrtip',
        // buttons: [
        //     {
        //         extend: 'excelHtml5',
        //         text: '<i class="fas fa-file-excel"></i> Export',
        //         className: 'btn btn-success'
        //     }
        // ],
        pageLength: 10,
        order: [[1, 'desc']]
    });
    $('#msdatatable2').DataTable({
        pageLength: 10,
        order: [[1, 'desc']]
    });
});
function markAsRead(event, id, element) {
    event.preventDefault(); 
    fetch('/notification/read/' + id, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(() => {
        window.location.href = element.href;
    });
    return false;
}
flatpickr(".datepicker", {
    dateFormat: "Y-m-d",
    allowInput: true
});
</script>
</body>
</html>