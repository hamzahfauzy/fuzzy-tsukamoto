<?php

use Libs\Database\DB;

$variables = DB::table('variables')->get();
$sahams = DB::table('saham')->get();

?>

<?php loadFile('fe/partials/header') ?>
    <div class="app-content">
        <div class="content-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="page-description d-flex align-items-center">
                            <div class="page-description-content flex-grow-1 d-flex justify-content-between">
                                <h1>Data Saham</h1>

                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSahamModal"><i class="material-icons-outlined">add</i> Tambah</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <table id="datatable1" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <?php foreach($variables as $variable): ?>
                                    <th><?= $variable['name']?></th>
                                    <?php endforeach ?>
                                    <th>Skor</th>
                                    <th>Kategori</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach ($sahams as $index => $saham): 
                                    $values = json_decode($saham['stock_values'], 1);
                                ?>
                                    <tr>
                                        <td><?=$index+1?></td>
                                        <td><?=$saham['name']?></td>
                                        <?php foreach($variables as $variable): ?>
                                        <td><?=$values[$variable['id']]?></td>
                                        <?php endforeach ?>
                                        <td><?=$saham['result']?></td>
                                        <td><?=$saham['category']?></td>
                                        <td>
                                            <a href="javascript:void(0)" data-id="<?=$saham['id']?>" data-bs-toggle="modal" data-bs-target="#editSahamModal" class="btn btn-warning editBtn"><i class="material-icons-outlined">edit</i> Edit</a>
                                            <a href="javascript:void(0)" data-id="<?=$saham['id']?>" class="btn btn-danger deleteBtn"><i class="material-icons-outlined">delete</i> Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="createSahamModal" tabindex="-1" aria-labelledby="createSahamModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createSahamModalLabel">Tambah Data Peraturan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="createForm">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nama</label>
                            <input type="text" class="form-control" name="name" id="name">
                        </div>
                        <?php foreach($variables as $variable): ?>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="values_<?=$variable['id']?>"><?=$variable['name']?></label>
                            <input type="text" class="form-control" name="values[]" id="values_<?=$variable['id']?>" data-varid="<?=$variable['id']?>">
                        </div>
                        <?php endforeach ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="createSaham">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="editSahamModal" tabindex="-1" aria-labelledby="editSahamModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editSahamModalLabel">Edit Data Saham</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="editForm">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nama</label>
                            <input type="text" class="form-control" name="name" id="name">
                        </div>
                        <?php foreach($variables as $variable): ?>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="values_<?=$variable['id']?>"><?=$variable['name']?></label>
                            <input type="text" class="form-control" name="values[]" id="values_<?=$variable['id']?>" data-varid="<?=$variable['id']?>">
                        </div>
                        <?php endforeach ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="editSaham">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php loadFile('fe/partials/footer', implode(' ', [
    '<script src="assets/plugins/datatables/datatables.min.js"></script>',
    "<script>const dataTable = $('#datatable1').on('draw.dt', function (e, settings, json, xhr) {
        document.querySelector('#datatable1').parentNode.classList.add('table-responsive')
    }).DataTable();</script>",
    '<script src="assets/js/saham.js"></script>',
])) ?>