<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Information</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container my-5">
    <h1 class="text-center mb-4">Product Information</h1>

    <?php if(session('success')): ?>
      <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- Product Input Form -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form class="row g-3" action="<?php echo e(route('products.add')); ?>" method="POST">
          <?php echo csrf_field(); ?>
          <div class="col-md-6">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Product Name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Product Category</label>
            <input type="text" name="category" class="form-control" placeholder="Enter Category" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Product Quantity</label>
            <input type="number" name="quantity" class="form-control" placeholder="Enter Quantity" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Product Price</label>
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter Price" required>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary me-2">Add Product</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Table for Product List Information -->
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">Product List</h5>
          <!-- Search Bar -->
          <form class="d-flex" method="GET" action="<?php echo e(route('products.index')); ?>">
            <input class="form-control me-2" type="search" name="search" placeholder="Search product name..." aria-label="Search" value="<?php echo e(request('search')); ?>">
            <button class="btn btn-outline-primary" type="submit">Search</button>
          </form>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>Product ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
              <tr>
                <td><?php echo e($product->id); ?></td>
                <td><?php echo e($product->name); ?></td>
                <td><?php echo e($product->category); ?></td>
                <td><?php echo e($product->quantity); ?></td>
                <td><?php echo e(number_format($product->price, 2)); ?></td>
                <td>
                  <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                  <form action="<?php echo e(route('products.delete', $product)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
              <tr>
                <td colspan="6" class="text-center">No products found.</td>
              </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php /**PATH C:\Users\STUDENT\Downloads\Products_Salcedo_BSIT3C\Products_Salcedo_BSIT3C\resources\views/ProductInfo.blade.php ENDPATH**/ ?>