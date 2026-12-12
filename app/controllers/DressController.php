<?php
declare(strict_types=1);

class DressController extends Controller
{
    public const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    private const MAX_IMAGE_BYTES = 2 * 1024 * 1024;
    private const IMAGE_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    /** Customer-facing catalogue. */
    public function index(): void
    {
        $q     = trim((string) ($_GET['q'] ?? ''));
        $size  = trim((string) ($_GET['size'] ?? ''));
        $color = trim((string) ($_GET['color'] ?? ''));
        $only  = !empty($_GET['available']);

        $this->view('dresses/index', [
            'title'   => 'Dresses',
            'dresses' => Dress::search($q, $size, $color, $only),
            'sizes'   => Dress::distinct('size'),
            'colors'  => Dress::distinct('color'),
            'filters' => compact('q', 'size', 'color', 'only'),
        ]);
    }

    /** Admin inventory table. */
    public function manage(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $this->view('dresses/manage', ['title' => 'Manage dresses', 'dresses' => Dress::search($q), 'q' => $q]);
    }

    public function createForm(): void
    {
        $this->form('Add new dress', url('dresses/create'), ['available' => 1]);
    }

    public function store(): void
    {
        [$data, $errors] = $this->validated();
        if (!$errors) {
            $data['image'] = $this->saveUpload($errors);
        }
        if ($errors) {
            $this->form('Add new dress', url('dresses/create'), $_POST, $errors);
            return;
        }
        Dress::create($data);
        flash('success', 'Dress "' . $data['name'] . '" added to the shop.');
        redirect('admin/dresses');
    }

    public function editForm(): void
    {
        $dress = Dress::find($this->id()) ?? Router::fail(false, 404, 'Dress not found.');
        $this->form('Edit dress', url('dresses/edit'), $dress);
    }

    public function update(): void
    {
        $id = $this->postId();
        $current = Dress::find($id) ?? Router::fail(false, 404, 'Dress not found.');

        [$data, $errors] = $this->validated();
        $newImage = null;
        if (!$errors) {
            $newImage = $this->saveUpload($errors);
        }
        if ($errors) {
            $this->form('Edit dress', url('dresses/edit'), $_POST + ['dress_id' => $id, 'image' => $current['image']], $errors);
            return;
        }

        $data['image'] = $current['image'];
        if ($newImage !== null) {                       // replaced
            Dress::deleteImageFile($current['image']);
            $data['image'] = $newImage;
        } elseif (isset($_POST['remove_image'])) {      // removed
            Dress::deleteImageFile($current['image']);
            $data['image'] = null;
        }

        Dress::update($id, $data);
        flash('success', 'Dress updated.');
        redirect('admin/dresses');
    }

    public function delete(): void
    {
        $id = $this->postId();
        $dress = Dress::find($id);
        try {
            Dress::delete($id);
            if ($dress) {
                Dress::deleteImageFile($dress['image']);
            }
            flash('success', 'Dress deleted.');
        } catch (PDOException $e) {
            // FK RESTRICT: dress still used by rentals
            flash('error', 'This dress has rentals and cannot be deleted. Mark it unavailable instead.');
        }
        redirect('admin/dresses');
    }

    private function form(string $title, string $action, array $old, array $errors = []): void
    {
        $this->view('dresses/form', ['title' => $title, 'action' => $action, 'old' => $old,
            'errors' => $errors, 'sizes' => self::SIZES]);
    }

    private function validated(): array
    {
        $in = $this->post('name', 'size', 'color', 'rental_price', 'description');
        $v = new Validator($in);
        $v->required('name', 'Name')->length('name', 'Name', 2, 100)
          ->inList('size', 'size', self::SIZES)
          ->required('color', 'Color')->length('color', 'Color', 2, 40)
          ->required('rental_price', 'Rental price')->number('rental_price', 'Rental price', 0, 99999999.99)
          ->length('description', 'Description', 0, 500);

        $data = [
            'name'         => $in['name'],
            'size'         => $in['size'],
            'color'        => $in['color'],
            'rental_price' => $in['rental_price'],
            'available'    => isset($_POST['available']) ? 1 : 0,
            'description'  => $in['description'] === '' ? null : $in['description'],
            'image'        => null,
        ];
        return [$data, $v->errors()];
    }

    /**
     * Validates and stores an uploaded photo.
     * The type is detected from the file contents (not the file name), size is capped,
     * and the stored name is random so nothing user-controlled reaches the file system.
     * Returns the new file name, or null when nothing was uploaded / on error.
     */
    private function saveUpload(array &$errors): ?string
    {
        $f = $_FILES['image'] ?? null;
        if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
            $errors['image'] = 'The upload failed. Try a smaller image.';
            return null;
        }
        if ($f['size'] > self::MAX_IMAGE_BYTES) {
            $errors['image'] = 'Image must be 2 MB or smaller.';
            return null;
        }
        $info = @getimagesize($f['tmp_name']);
        $ext  = $info ? (self::IMAGE_TYPES[$info[2]] ?? null) : null;
        if (!$ext) {
            $errors['image'] = 'Only JPG, PNG or WEBP images are allowed.';
            return null;
        }
        $dir = BASE_PATH . '/public/uploads/dresses';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) {
            $errors['image'] = 'Could not save the image on the server.';
            return null;
        }
        return $name;
    }
}
