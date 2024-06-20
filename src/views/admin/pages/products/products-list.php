 <?php
    include 'src/views/admin/layouts/header.php';
    ?>
 <div class="col-lg-12 grid-margin stretch-card">
     <div class="card">
         <div class="card-body">
             
             <h4 class="card-title">Danh sách sản phẩm</h4>
             <div class="table-responsive">
                 <table class="table table-striped">
                     <thead>
                         <tr>
                             <th>
                                 ID
                             </th>
                             <th>
                                 Name
                             </th>
                             <th>
                                 Price
                             </th>
                             <th>
                                 Description
                             </th>
                             <th>
                                 Thương hiệu
                             </th>
                             <th>
                                 Loại sản phẩm
                             </th>
                             <th>
                                 Thumbnail
                             </th>
                             <th>
                                 Image
                             </th>
                             <th>
                                 Quantity
                             </th>
                             <th>
                                 DiscountPrice
                             </th>
                             <th>DiscountRate

                             </th>
                             <th>
                                 Status
                             </th>
                         </tr>
                     </thead>
                     <?php
                        if (isset($data) && is_array($data) && count($data) > 0) {
                            foreach ($data as $item) :
                        ?>
                             <tbody>
                                 <tr>
                                     <td>
                                         <?= $item['id']; ?>
                                     </td>
                                     <td>
                                         <?= $item['name']; ?>
                                     </td>
                                     <td><?= number_format($item['price'], 0, ',', '.'); ?> VNĐ</td>
                                     <td>
                                         <?= $item['description']; ?>
                                     </td>
                                     <td>
                                         <?= $item['brand_id']; ?>
                                     </td>
                                     <td>
                                         <?= $item['category_id']; ?>
                                     </td>
                                     <td>
                                         <img src="/public/uploads/<?= $item['thumbnail'];
                                                                    ?>" alt="<?= $item['name']; ?>" width="100px">
                                     </td>
                                     <td class="product-img">
                                         <img src="/public/uploads/<?= $item['image'];
                                                                    ?>" alt="<?= $item['name']; ?>" width="100px">
                                     </td>
                                     <td>
                                         <?= $item['quantity']; ?>
                                     </td>
                                     <td>
                                         <?= $item['discountPrice']; ?>
                                     </td>
                                     <td>
                                         <?= $item['discountRate']; ?>
                                     </td>
                                     <td>
                                     <td><?= ($item['status'] == 1) ? "Hoạt động" : "Không hoạt động" ?></td>
                                     </td>
                                     <td>
                                         <div class="d-flex align-items-center">
                                         <a  href="?url=products-detail&id=<?= $item['id']; ?>"> 
                                         <button type="button" class="btn btn-info btn-sm btn-icon-text mr-3">
                                       Detail
                                       <i class="typcn typcn-edit btn-icon-append"></i>
                                   </button>
                                         </a>
                                             <a href="/admin?url=products-edit&id=<?= $item['id'] ?>">
                                             <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                                               Edit
                                               <i class="typcn typcn-edit btn-icon-append"></i>
                                           </button>
                                             </a>
                                             <a href="/admin?url=products-delete&id=<?= $item['id'] ?>">
                                             <button type="button" class="btn btn-danger btn-sm btn-icon-text" onclick="return confirm('Are you sure you want to delete this product?');">
                                                 Delete
                                                 <i class="typcn typcn-delete-outline btn-icon-append"></i>
                                             </button>
                                             </a>
                                         </div>
                                     </td>
                                 </tr>

                             </tbody>
                         <?php
                            endforeach;
                        } else {
                            ?>
                         <tr>
                             <td colspan="10" style="text-align: center;">Không có sản phẩm</td>
                         </tr>
                     <?php
                        }
                        ?>
                 </table>
             </div>
         </div>
     </div>
 </div>
 <script>
    document.addEventListener('DOMContentLoaded', function () {
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl, {
                html: true,
                sanitize: false
            })
        })
    });
 </script>
