$('#createVariable').click(function(){
    const formData = new FormData;
    formData.append('name', $('#createForm').find('#name').val())
    formData.append('low_value[]', $('#createForm').find('#low_value_1').val())
    formData.append('low_value[]', $('#createForm').find('#low_value_2').val())

    formData.append('middle_value[]', $('#createForm').find('#middle_value_1').val())
    formData.append('middle_value[]', $('#createForm').find('#middle_value_2').val())
    formData.append('middle_value[]', $('#createForm').find('#middle_value_3').val())

    formData.append('high_value[]', $('#createForm').find('#high_value_1').val())
    formData.append('high_value[]', $('#createForm').find('#high_value_2').val())

    fetch('/variables', {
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

$('#editVariable').click(function(){
    const formData = new FormData;
    const id = $('#editForm').find('#id').val()
    formData.append('_method', 'PUT')
    formData.append('name', $('#editForm').find('#name').val())
    
    formData.append('low_value[]', $('#editForm').find('#low_value_1').val())
    formData.append('low_value[]', $('#editForm').find('#low_value_2').val())

    formData.append('middle_value[]', $('#editForm').find('#middle_value_1').val())
    formData.append('middle_value[]', $('#editForm').find('#middle_value_2').val())
    formData.append('middle_value[]', $('#editForm').find('#middle_value_3').val())

    formData.append('high_value[]', $('#editForm').find('#high_value_1').val())
    formData.append('high_value[]', $('#editForm').find('#high_value_2').val())

    fetch('/variables?id=' + id, {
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

    fetch('/variables?id=' + id, {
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

    fetch('/variable?id=' + id)
    .then(res => res.json())
    .then(res => {
        if(res.message == 'data retrieved')
        {
            const lowValue = JSON.parse(res.data.low_value)
            const middleValue = JSON.parse(res.data.middle_value)
            const highValue = JSON.parse(res.data.high_value)

            $('#editForm').find('#id').val(res.data.id)
            $('#editForm').find('#name').val(res.data.name)
            $('#editForm').find('#low_value_1').val(lowValue[0])
            $('#editForm').find('#low_value_2').val(lowValue[1])
            
            $('#editForm').find('#middle_value_1').val(middleValue[0])
            $('#editForm').find('#middle_value_2').val(middleValue[1])
            $('#editForm').find('#middle_value_3').val(middleValue[2])

            $('#editForm').find('#high_value_1').val(highValue[0])
            $('#editForm').find('#high_value_2').val(highValue[1])
            
        }
        else
        {
            alert(res.message)
        }
    })
    .catch(error => alert(error))
})