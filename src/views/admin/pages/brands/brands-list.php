<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Danh sách thương hiệu</h4>
            <div class="table-responsive pt-3">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>
                                ID
                            </th>
                            <th>
                                Tên thương hiệu
                            </th>
                            <th>
                                Hình ảnh
                            </th>

                            <th>
                                Số lượng
                            </th>
                            <th>
                                Trạng thái
                            </th>
                            <th>

                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($data as $d):
                            ?>
                            <tr>
                                <td>
                                    <?= $d['id'] ?>
                                </td>
                                <td>
                                    <?= $d['name'] ?>

                                </td>
                                <td>
                                   <img src="./public/uploads/<?= $d['image'] ?>" alt="" width="100%">

                                </td>
                                <td>
                                    <?= $d['quantity'] ?>

                                </td>
                                <td>
                                <?= $d['status'] == 1 ? 'Hoạt động' : 'Không hoạt động' ?>

                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        
                                        <a href="?url=edit-Brand&id=<?= $d['id'] ?>" class="btn btn-success btn-sm btn-icon-text mr-3">
                                                Sửa
                                                <i class="typcn typcn-edit btn-icon-append"></i>
                                            </a>
                                     
                                        <a href="?url=delete-Brand&id=<?= $d['id'] ?>" onclick="return confirm('Bạn chắc chứ?')" class="btn btn-danger btn-sm btn-icon-text">
                                                Xóa
                                                <i class="typcn typcn-delete-outline btn-icon-append"></i>
                                            </a>
                                    </div>
                            </tr>
                            <?php
                        endforeach;
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>