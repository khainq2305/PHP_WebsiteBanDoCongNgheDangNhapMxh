<div class="col-12 grid-margin ">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Thêm sản phẩm</h4>
            <form class="forms-sample">
                <div class="form-group">
                    <label for="exampleInputName1">Tên sản phẩm</label>
                    <input type="text" class="form-control" id="exampleInputName1" placeholder="Name">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail3">Mô tả sản phẩm</label>
                    <textarea class="form-control" id="exampleTextarea1" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="exampleInputPassword4">Thương hiệu</label>
                    <select class="form-control" id="exampleFormControlSelect2">
                        <option>PHP IN TÊN THƯƠNG HIỆU</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="exampleSelectGender">Phân loại sản phẩm</label>
                    <select class="form-control" id="exampleSelectGender">
                        <option>Buồn ngủ quá</option>
                        <option>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Hình ảnh</label>
                    <input type="file" name="img[]" class="file-upload-default">
                    <div class="input-group col-xs-12">
                        <input type="file" class="form-control file-upload-info" disabled placeholder="Upload Image">
                        <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Tải lên</button>
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <label>Thumbnail</label>
                    <input type="file" name="img[]" class="file-upload-default">
                    <div class="input-group col-xs-12">
                        <input type="file" class="form-control file-upload-info" disabled placeholder="Upload Image">
                        <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Tải lên</button>
                        </span>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="">Giá tiền</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">Giá tiền</span>
                                </div>

                                <input type="number" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">VNĐ</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="">Giá giảm (phần trăm)</label>

                            <div class="input-group">
                                <input type="number" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="">Giá giảm (giá tiền)</label>

                            <div class="input-group">

                                <input type="number" class="form-control" aria-label="Amount (to the nearest dollar)">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">VNĐ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="">Kích thước</label>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">Dài</span>
                                </div>

                                <input type="number" class="form-control">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">Rộng</span>
                                </div>

                                <input type="number" class="form-control">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">Cao</span>
                                </div>

                                <input type="number" class="form-control">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">cm</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-primary text-white">Số lượng</span>
                                </div>
                                <input type="number" class="form-control">
                            </div>
                        </div>

                    </div>
                    <div class="form-group">
                        <div class="row"></div>
                        <label>Trạng thái</label>
                        <div class="form-check form-check-success">
                            <label class="toggle-switch toggle-switch-success">
                                <input type="checkbox" checked>
                                <span class="toggle-slider round"></span>
                            </label>

                        </div>


                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Thêm</button>
            </form>
        </div>
    </div>
</div>