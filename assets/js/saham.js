$('#createSaham').click(function(){
    const formData = new FormData;
    formData.append('name', $('#createForm').find('#name').val())
    $('#createForm').find('[name^=values]').each(function(){
        const el = $(this)
        formData.append('stock_values['+el.data('varid')+']', el.val())
    })

    fetch('/sahams', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message)
        if(res.message == 'insert data success')
        {
            window.location.reload()
        }
    })
    .catch(error => alert(error))
})

$('#editSaham').click(function(){
    const formData = new FormData;
    const id = $('#editForm').find('#id').val()
    formData.append('_method', 'PUT')
    formData.append('name', $('#editForm').find('#name').val())
    $('#editForm').find('[name^=values]').each(function(){
        const el = $(this)
        formData.append('stock_values['+el.data('varid')+']', el.val())
    })

    fetch('/sahams?id=' + id, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message)
        if(res.message == 'update data success')
        {
            window.location.reload()
        }
    })
    .catch(error => alert(error))
})

$('.deleteBtn').click(function(){
    if(!confirm('Apakah anda yakin akan menghapus data ini ?')) return
    const id = $(this).data('id')

    fetch('/sahams?id=' + id, {
        method: 'DELETE',
    })
    .then(res => res.json())
    .then(res => {
        alert(res.message)
        if(res.message == 'delete data success')
        {
            window.location.reload()
        }
    })
    .catch(error => alert(error))
})

$('.editBtn').click(function(){
    const id = $(this).data('id')

    fetch('/saham?id=' + id)
    .then(res => res.json())
    .then(res => {
        if(res.message == 'data retrieved')
        {
            const values = JSON.parse(res.data.stock_values)

            $('#editForm').find('#id').val(res.data.id)
            $('#editForm').find('#name').val(res.data.name)

            $.each(values, function(i){
                $('#editForm').find('#values_'+i).val(values[i])
            })
            
        }
        else
        {
            alert(res.message)
        }
    })
    .catch(error => alert(error))
})