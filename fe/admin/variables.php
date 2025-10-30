<?php

use Libs\Database\DB;

$variables = DB::table('variables')->get();

?>

<?php loadFile('fe/partials/header') ?>
    <div class="app-content">
        <div class="content-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="page-description d-flex align-items-center">
                            <div class="page-description-content flex-grow-1 d-flex justify-content-between">
                                <h1>Data Variabel</h1>

                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createVariableModal"><i class="material-icons-outlined">add</i> Tambah</button>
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
                                    <th>Nilai Rendah</th>
                                    <th>Nilai Sedang</th>
                                    <th>Nilai Tinggi</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach ($variables as $index => $variable): 
                                    $lowValue = json_decode($variable['low_value']);
                                    $middleValue = json_decode($variable['middle_value']);
                                    $highValue = json_decode($variable['high_value']);
                                ?>
                                    <tr>
                                        <td><?=$index+1?></td>
                                        <td><?=$variable['name']?></td>
                                        <td>(<?=$lowValue[0].', ',$lowValue[1]?>)</td>
                                        <td>(<?=$middleValue[0].', ',$middleValue[1].', ',$middleValue[2]?>)</td>
                                        <td>(<?=$highValue[0].', ',$highValue[1]?>)</td>
                                        <td>
                                            <a href="javascript:void(0)" data-id="<?=$variable['id']?>" data-bs-toggle="modal" data-bs-target="#editVariableModal" class="btn btn-warning editBtn"><i class="material-icons-outlined">edit</i> Edit</a>
                                            <a href="javascript:void(0)" data-id="<?=$variable['id']?>" class="btn btn-danger deleteBtn"><i class="material-icons-outlined">delete</i> Hapus</a>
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
        <div class="modal fade" id="createVariableModal" tabindex="-1" aria-labelledby="createVariableModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createVariableModalLabel">Tambah Data Variable</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="createForm">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nama</label>
                            <input type="text" class="form-control" name="name" id="name">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Rendah</label>
                            <input type="text" class="form-control" name="low_value[]" id="low_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="low_value[]" id="low_value_2" placeholder="Batas Atas">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Sedang</label>
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_2" placeholder="Batas Sedang">
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_3" placeholder="Batas Atas">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Tinggi</label>
                            <input type="text" class="form-control" name="high_value[]" id="high_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="high_value[]" id="high_value_2" placeholder="Batas Atas">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="createVariable">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="editVariableModal" tabindex="-1" aria-labelledby="editVariableModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editVariableModalLabel">Edit Data Variable</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="editForm">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nama</label>
                            <input type="text" class="form-control" name="name" id="name">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Rendah</label>
                            <input type="text" class="form-control" name="low_value[]" id="low_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="low_value[]" id="low_value_2" placeholder="Batas Atas">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Sedang</label>
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_2" placeholder="Batas Sedang">
                            <input type="text" class="form-control" name="middle_value[]" id="middle_value_3" placeholder="Batas Atas">
                        </div>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="name">Nilai Tinggi</label>
                            <input type="text" class="form-control" name="high_value[]" id="high_value_1" placeholder="Batas Bawah">
                            <input type="text" class="form-control" name="high_value[]" id="high_value_2" placeholder="Batas Atas">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="editVariable">Submit</button>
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
    '<script src="assets/js/variables.js"></script>',
])) ?>