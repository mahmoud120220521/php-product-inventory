<?php
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        ['id'=>1,'name'=>'Phone X','description'=>'Smartphone','price'=>499.99,'category'=>'Electronics'],
        ['id'=>2,'name'=>'Notebook','description'=>'College notebook','price'=>5.5,'category'=>'Books']
    ];
}
$products = $_SESSION['products'];
$errors = [];
$submittedData = ['name'=>'','description'=>'','price'=>'','category'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = $_POST['category'] ?? '';
    $submittedData['name'] = $name;
    $submittedData['description'] = $description;
    $submittedData['price'] = $price;
    $submittedData['category'] = $category;
    if ($name === '') { $errors['name'] = 'The product name is required'; }
    if ($description === '') { $errors['description'] = 'The description is required'; }
    if ($price === '') { $errors['price'] = 'The price is required'; }
    elseif (!is_numeric($price)) { $errors['price'] = 'Price must be a number'; }
    elseif ((float)$price <= 0) { $errors['price'] = 'Price must be greater than 0'; }
    if ($category === '') { $errors['category'] = 'Category is required'; }
    if (empty($errors)) {
        $newId = count($products) + 1;
        $newProduct = [
            'id' => $newId,
            'name' => $name,
            'description' => $description,
            'price' => (float)$price,
            'category' => $category
        ];
        $products[] = $newProduct;
        $_SESSION['products'] = $products;
        $_SESSION['success'] = 'Product added successfully';
        $submittedData = ['name'=>'','description'=>'','price'=>'','category'=>''];
        header('Location: '.$_SERVER['PHP_SELF']);
        exit;
    }
}
$success = $_SESSION['success'] ?? '';
if ($success) { unset($_SESSION['success']); }
$categories = ['Electronics','Books','Clothing','Other'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <div class="row">
        <div class="col-8">
            <h3>Product List</h3>
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">Please fix the errors in the form below.</div>
            <?php endif; ?>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Category</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['id']); ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['description']); ?></td>
                        <td><?php echo number_format($p['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($p['category']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="col-4">
            <h3>Add Product</h3>
            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData['name']); ?>">
                    <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['name']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($submittedData['description']); ?></textarea>
                    <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['description']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData['price']); ?>">
                    <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['price']); ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
                        <option value="">Select category</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo htmlspecialchars($c); ?>" <?php echo ($submittedData['category'] === $c) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['category'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['category']); ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
