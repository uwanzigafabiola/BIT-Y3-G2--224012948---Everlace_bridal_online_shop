<?php
declare(strict_types=1);

class FittingController extends Controller
{
    public function index(): void
    {
        $fittings = Auth::isAdmin() ? Fitting::all() : Fitting::forCustomer(Auth::id());
        $this->view('fittings/index', ['title' => 'Fittings', 'fittings' => $fittings]);
    }

    public function createForm(): void
    {
        $rentalId = filter_input(INPUT_GET, 'rental_id', FILTER_VALIDATE_INT) ?: '';
        $this->form('Book a fitting', url('fittings/create'), ['rental_id' => $rentalId]);
    }

    public function store(): void
    {
        [$data, $errors] = $this->validated();
        if ($errors) {
            $this->form('Book a fitting', url('fittings/create'), $_POST, $errors);
            return;
        }
        Fitting::create($data);
        flash('success', 'Fitting booked.');
        redirect('fittings');
    }

    public function editForm(): void
    {
        $fitting = Fitting::find($this->id()) ?? Router::fail(false, 404, 'Fitting not found.');
        $fitting['fitting_date'] = str_replace(' ', 'T', substr($fitting['fitting_date'], 0, 16));
        $this->form('Edit fitting', url('fittings/edit'), $fitting);
    }

    public function update(): void
    {
        $id = $this->postId();
        if (!Fitting::find($id)) {
            Router::fail(false, 404, 'Fitting not found.');
        }
        [$data, $errors] = $this->validated();
        if ($errors) {
            $this->form('Edit fitting', url('fittings/edit'), $_POST + ['fitting_id' => $id], $errors);
            return;
        }
        Fitting::update($id, $data);
        flash('success', 'Fitting updated.');
        redirect('fittings');
    }

    public function delete(): void
    {
        Fitting::delete($this->postId());
        flash('success', 'Fitting deleted.');
        redirect('fittings');
    }

    private function form(string $title, string $action, array $old, array $errors = []): void
    {
        $this->view('fittings/form', [
            'title' => $title, 'action' => $action, 'old' => $old, 'errors' => $errors,
            'rentals' => Rental::options(Auth::isAdmin() ? null : Auth::id()),
        ]);
    }

    private function validated(): array
    {
        $in = $this->post('rental_id', 'fitting_date', 'notes');
        $v = new Validator($in);
        $v->required('rental_id', 'Rental')->required('fitting_date', 'Fitting date')
          ->dateTime('fitting_date', 'Fitting date')->length('notes', 'Notes', 0, 255);

        // Customers may only book fittings for their own rentals.
        $allowed = array_map('intval', array_column(Rental::options(Auth::isAdmin() ? null : Auth::id()), 'rental_id'));
        if (!ctype_digit($in['rental_id']) || !in_array((int) $in['rental_id'], $allowed, true)) {
            $v->fail('rental_id', 'Choose a valid rental.');
        }

        $data = [
            'rental_id'    => (int) $in['rental_id'],
            'fitting_date' => $v->passes() ? Fitting::toSql($in['fitting_date']) : '',
            'notes'        => $in['notes'] === '' ? null : $in['notes'],
            'completed'    => Auth::isAdmin() && isset($_POST['completed']) ? 1 : 0,
        ];
        return [$data, $v->errors()];
    }
}
