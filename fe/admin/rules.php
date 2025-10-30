<?php

use Libs\Database\DB;

$rules = DB::table('rules')->get();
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
                                <h1>Data Peraturan</h1>

                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRuleModal"><i class="material-icons-outlined">add</i> Tambah</button>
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
                                    <th>Output</th>
                                    <?php foreach($variables as $variable): ?>
                                    <th><?= $variable['name']?></th>
                                    <?php endforeach ?>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach ($rules as $index => $rule): 
                                    $ruleContent = json_decode($rule['rule_content'], 1);
                                ?>
                                    <tr>
                                        <td><?=$index+1?></td>
                                        <td><?=$rule['result']?></td>
                                        <?php foreach($variables as $variable): ?>
                                        <td><?=$ruleContent[$variable['id']]?></td>
                                        <?php endforeach ?>
                                        <td>
                                            <a href="javascript:void(0)" data-id="<?=$rule['id']?>" data-bs-toggle="modal" data-bs-target="#editRuleModal" class="btn btn-warning editBtn"><i class="material-icons-outlined">edit</i> Edit</a>
                                            <a href="javascript:void(0)" data-id="<?=$rule['id']?>" class="btn btn-danger deleteBtn"><i class="material-icons-outlined">delete</i> Hapus</a>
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
        <div class="modal fade" id="createRuleModal" tabindex="-1" aria-labelledby="createRuleModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createRuleModalLabel">Tambah Data Peraturan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="createForm">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="result">Output</label>
                            <input type="text" class="form-control" name="result" id="result">
                        </div>
                        <?php foreach($variables as $variable): ?>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="rule_content_<?=$variable['id']?>"><?=$variable['name']?></label>
                            <select class="form-select" name="rule_content[]" id="rule_content_<?=$variable['id']?>" data-varid="<?=$variable['id']?>">
                                <option>Rendah</option>
                                <option>Sedang</option>
                                <option>Tinggi</option>
                            </select>
                        </div>
                        <?php endforeach ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="createRule">Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="editRuleModal" tabindex="-1" aria-labelledby="editRuleModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editRuleModalLabel">Edit Data Peraturan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="editForm">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group mt-2">
                            <label class="mb-1" for="result">Output</label>
                            <input type="text" class="form-control" name="result" id="result">
                        </div>
                        <?php foreach($variables as $variable): ?>
                        <div class="form-group mt-2">
                            <label class="mb-1" for="rule_content_<?=$variable['id']?>"><?=$variable['name']?></label>
                            <select class="form-select" name="rule_content[]" id="rule_content_<?=$variable['id']?>" data-varid="<?=$variable['id']?>">
                                <option>Rendah</option>
                                <option>Sedang</option>
                                <option>Tinggi</option>
                            </select>
                        </div>
                        <?php endforeach ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="editRule">Submit</button>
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
    '<script src="assets/js/rules.js"></script>',
])) ?>