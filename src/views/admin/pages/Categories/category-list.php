<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Phân loại sản phẩm</h4>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>
                                ID phân loại
                            </th>
                            <th>
                                Tên
                            </th>
                            <th>
                                Trạng thái
                            </th>
                            <th>
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (
                            isset($data) && is_array($data) && count($data) > 0
                        ) {
                            foreach ($data as $item) : ?>
                                <tr>
                                    <td>
                                        <?= $item['id'] ?>
                                    </td>
                                    <td>
                                        <?= $item['name'] ?>
                                    </td>
                                    <td>
                                        <?= $item['status'] == 1 ? 'HOẠT ĐỘNG' : 'KHÔNG HOẠT ĐỘNG' ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="?url=edit-categories&id=<?= $item['id'] ?>" onclick="return confirm('Có muốn sửa hong?')">
                                                <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">Sửa<i class="typcn typcn-edit btn-icon-append"></i>
                                                </button>
                                            </a>

                                            <a href="?url=delete-categories&id=<?= $item['id'] ?>" onclick="return confirm('Có muốn xóa hong?')">
                                                <button type="button" class="btn btn-danger btn-sm btn-icon-text">Xóa<i class="typcn typcn-delete-outline btn-icon-append"></i>
                                                </button>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                    </tbody>
                <?php endforeach;
                        } else {
                ?>
                <tr>
                    <td colspan="10" style="text-align: center;">Không có loại sản phẩm</td>
                </tr>
            <?php
                        } ?>
                </table>
            </div>
        </div>
    </div>
</div>