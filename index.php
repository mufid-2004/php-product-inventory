<?php
session_start();

// أول مرة، خزّن المنتجات في السيشن
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            'id' => 1,
            'name' => 'Laptop',
            'description' => 'جهاز لابتوب للاستخدام اليومي',
            'price' => 850,
            'category' => 'Electronics'
        ],
        [
            'id' => 2,
            'name' => 'Book',
            'description' => 'كتاب لتعلم PHP',
            'price' => 30,
            'category' => 'Education'
        ]
    ];
}

$products = &$_SESSION['products'];

$errors = [];
$msgOk = '';
$oldValues = [];
$editId = null;

// حذف منتج
if (isset($_POST['delete_id'])) {
    foreach ($products as $key => $p) {
        if ($p['id'] == $_POST['delete_id']) {
            unset($products[$key]);
            $msgOk = "تم حذف المنتج";
            break;
        }
    }
}

// تجهيز للتعديل
if (isset($_GET['edit_id'])) {
    foreach ($products as $p) {
        if ($p['id'] == $_GET['edit_id']) {
            $oldValues = $p;
            $editId = $p['id'];
            break;
        }
    }
}

// اضافة او تحديث
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_id'])) {
    $oldValues = $_POST;

    // التحقق
    if (empty($_POST['name'])) {
        $errors['name'] = "الاسم مطلوب";
    }
    if (empty($_POST['description'])) {
        $errors['description'] = "الوصف مطلوب";
    }
    if (empty($_POST['price'])) {
        $errors['price'] = "حقل السعر مطلوب";
    } else {
        if (!is_numeric($_POST['price'])) {
            $errors['price'] = "السعر يجب أن يكون رقم";
        } elseif ($_POST['price'] <= 0) {
            $errors['price'] = "السعر يجب أن يكون أكبر من صفر";
        }
    }
    if (empty($_POST['category'])) {
        $errors['category'] = "اختر فئة";
    }

    // لو ما في أخطاء
    if (empty($errors)) {
        if (!empty($_POST['edit_id'])) {
            // تحديث منتج قديم
            foreach ($products as &$p) {
                if ($p['id'] == $_POST['edit_id']) {
                    $p['name'] = htmlspecialchars($_POST['name']);
                    $p['description'] = htmlspecialchars($_POST['description']);
                    $p['price'] = $_POST['price'];
                    $p['category'] = htmlspecialchars($_POST['category']);
                    $msgOk = "تم تحديث المنتج";
                    break;
                }
            }
        } else {
            // إضافة جديد
            $newId = count($products) + 1;
            $products[] = [
                'id' => $newId,
                'name' => htmlspecialchars($_POST['name']),
                'description' => htmlspecialchars($_POST['description']),
                'price' => $_POST['price'],
                'category' => htmlspecialchars($_POST['category'])
            ];
            $msgOk = "تمت إضافة المنتج بنجاح";
        }
        $oldValues = [];
        $editId = null;
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-3"> قائمة المنتجات</h2>

    <?php if (!empty($msgOk)): ?>
        <div class="alert alert-success">Done <?php echo $msgOk; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"> حدثت بعض الأخطاء، تأكد من البيانات.</div>
    <?php endif; ?>

    <!-- جدول المنتجات -->
    <table class="table table-striped">
        <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>الوصف</th>
            <th>السعر</th>
            <th>الفئة</th>
            <th>إجراءات</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['description']); ?></td>
                <td><?php echo number_format($p['price'], 2) . " $"; ?></td>
                <td><?php echo htmlspecialchars($p['category']); ?></td>
                <td>
                    <a href="?edit_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">تعديل</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?php echo $p['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3 class="mt-4"><?php echo $editId ? " تعديل المنتج" : " إضافة منتج جديد"; ?></h3>
    <form method="post" class="mt-3">
        <?php if ($editId): ?>
            <input type="hidden" name="edit_id" value="<?php echo $editId; ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" value="<?php echo $oldValues['name'] ?? ''; ?>">
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?php echo $errors['name']; ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">الوصف</label>
            <textarea name="description" class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"><?php echo $oldValues['description'] ?? ''; ?></textarea>
            <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?php echo $errors['description']; ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">السعر</label>
            <input type="text" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>" value="<?php echo $oldValues['price'] ?? ''; ?>">
            <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?php echo $errors['price']; ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">الفئة</label>
            <select name="category" class="form-control <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
                <option value="">-- اختر --</option>
                <?php
                $cats = ['Electronics', 'Education', 'Clothing'];
                foreach ($cats as $c): ?>
                    <option value="<?php echo $c; ?>" <?php echo (isset($oldValues['category']) && $oldValues['category'] === $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?><div class="invalid-feedback"><?php echo $errors['category']; ?></div><?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $editId ? "تحديث" : "إضافة"; ?></button>
    </form>
</div>

<!-- My GitHub: https://github.com/username/php-product-inventory -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
