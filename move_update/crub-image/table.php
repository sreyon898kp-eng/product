<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body class="bg-secondary">
<div class="container mt-4 p-4 shadow rounded-3">

    <button id="add" class="btn btn-outline-dark float-end mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
        + Add Product
    </button>

    <!-- Table -->
    <table class="table table-hover text-center table-secondary">
        <thead class="table table-hover text-center table-dark">
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>QTY</th>
                <th>Price</th>
                <th>Total</th>
                <th>Discount</th>
                <th>Payment</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php 
            require 'connection.php';
            $select = "SELECT * FROM tbl_product";
            $rs = $conn->query($select);

            while($row = mysqli_fetch_assoc($rs)){
                echo '
                <tr>
                    <td>'.$row['id'].'</td>
                    <td>'.$row['pro_name'].'</td>
                    <td>'.$row['qty'].'</td>
                    <td>$'.$row['price'].'</td>
                    <td>$'.$row['total'].'</td>
                    <td>'.$row['discount'].'%</td>
                    <td>$'.$row['payment'].'</td>
                    <td>
                        <img src="image/'.$row['image'].'" width="40" height="40" class="rounded-circle product-img">
                    </td>
                    <td>                   
                        <a href="delete.php?id='.$row['id'].'" class="btn btn-outline-danger"> Delete</a>
                        <button class="btn btn-outline-warning edit-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">Edit</button>
                    </td>
                </tr>';
            }
        ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="form" action="insert.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">

                    <input type="hidden" name="id" id="pid">

                    <div class="mb-2">
                        <label>Product Name</label>
                        <input id="product" name="pro_name" type="text" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>QTY</label>
                        <input id="qty" name="qty" type="number" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Price</label>
                        <input id="price" name="price" type="number" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Image</label><br>
                        <img id="image" src="https://i.pinimg.com/736x/4c/3e/02/4c3e027d03ea726d4696eb368852a174.jpg"
                             width="100" height="100" class="rounded-circle mb-2">
                        <input id="file" name="file" type="file" class="form-control">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="save" name="submit" class="btn btn-primary">Save</button>
                    <button type="submit" id="update" name="update" class="btn btn-warning">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- Script -->
<script>
$(document).ready(function(){

    $('#update').hide()
    $('#file').hide()

    // click image to upload
    $('#image').click(function(){
        $('#file').click()
    })

    // preview image
    $('#file').change(function(){
        let file = this.files[0]
        if(file){
            let img = URL.createObjectURL(file)
            $('#image').attr('src', img)
        }
    })

    // Add mode
    $('#add').click(function(){
        $('#save').show()
        $('#update').hide()
        $('#exampleModalLabel').text('Add Product')
        $('#form').attr('action','insert.php')
        $('#form')[0].reset()
        $('#image').attr('src','https://i.pinimg.com/736x/4c/3e/02/4c3e027d03ea726d4696eb368852a174.jpg')
    })

    // Edit mode
    $(document).on('click','.edit-btn',function(){

        $('#save').hide()
        $('#update').show()
        $('#exampleModalLabel').text('Edit Product')
        $('#form').attr('action','update.php')

        const row = $(this).closest('tr')

        const id = row.find('td:eq(0)').text().trim()
        const pro_name = row.find('td:eq(1)').text().trim()
        const qty = row.find('td:eq(2)').text().trim()
        const price = row.find('td:eq(3)').text().trim().replace('$','')
        const image = row.find('.product-img').attr('src')

        $('#pid').val(id)
        $('#product').val(pro_name)
        $('#qty').val(qty)
        $('#price').val(price)
        $('#image').attr('src', image)
    })
})
</script>

</body>
</html>

