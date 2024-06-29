<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="table-responsive pt-3">
                <table class="table table-striped project-orders-table">
                    <thead>
                        <tr>
                            <th class="ml-5">ID người dùng</th>
                            <th>Họ</th>
                            <th>Tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Tỉnh/Thành</th>
                            <th>Quận/Huyện</th>
                            <th>Địa chỉ chi tiết</th>
                            <th>Trạng thái</th>
                            <th>Vai trò</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        ?>
                        <?php
                        foreach ($result as $user):
                            ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= $user['lastName'] ?></td>
                                <td><?= $user['firstName'] ?></td>
                                <td><?= $user['email'] ?></td>
                                <td><?= $user['phone'] ?></td>
                                <td><?= $user['province_name'] ?></td>
                                <td><?= $user['district_name'] ?></td>
                                <td><?= $user['address'] ?></td>
                                <td><?= ( $user['status'] == 1 ? 'Đang hoạt động' : 'vô hiệu hóa' ) ?></td>
                                <td><?= ( $user['role'] == 1 ? 'client' : 'admin' ) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="/admin/edit-user/<?= $user['id'] ?>">
                                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                                                Sửa
                                                <i class="typcn typcn-edit btn-icon-append"></i>
                                            </button>
                                        </a>
                                        <a href="/admin/delete-user/<?= $user['id'] ?>"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này không?');">
                                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                                                Xóa
                                                <i class="typcn typcn-delete-outline btn-icon-append"></i>
                                            </button>
                                        </a>

                                    </div>
                                </td>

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