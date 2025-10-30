$('#createRule').click(function(){
    const formData = new FormData;
    formData.append('result', $('#createForm').find('#result').val())
    $('#createForm').find('[name^=rule_content]').each(function(){
        const el = $(this)
        formData.append('rule_content['+el.data('varid')+']', el.val())
    })

    fetch('/rules', {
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

$('#editRule').click(function(){
    const formData = new FormData;
    const id = $('#editForm').find('#id').val()
    formData.append('_method', 'PUT')
    formData.append('result', $('#editForm').find('#result').val())
    
    $('#editForm').find('[name^=rule_content]').each(function(){
        const el = $(this)
        formData.append('rule_content['+el.data('varid')+']', el.val())
    })

    fetch('/rules?id=' + id, {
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

    fetch('/rules?id=' + id, {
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

    fetch('/rule?id=' + id)
    .then(res => res.json())
    .then(res => {
        if(res.message == 'data retrieved')
        {
            const ruleContent = JSON.parse(res.data.rule_content)

            $('#editForm').find('#id').val(res.data.id)
            $('#editForm').find('#result').val(res.data.result)

            $.each(ruleContent, function(i){
                $('#editForm').find('#rule_content_'+i).val(ruleContent[i])
            })
            
        }
        else
        {
            alert(res.message)
        }
    })
    .catch(error => alert(error))
})