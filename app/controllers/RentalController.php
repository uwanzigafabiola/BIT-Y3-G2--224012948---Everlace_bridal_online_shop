<?php
declare(strict_types=1);

class RentalController extends Controller
{
    public function index(): void
    {
        $rentals = Auth::isAdmin() ? Rental::all() : Rental::forCustomer(Auth::id());
        $this->view('rentals/index', ['title' => 'Rentals', 'rentals' => $rentals]);
    }

    public function createForm(): void
    {
        $dressId = filter_input(INPUT_GET, 'dress_id', FILTER_VALIDATE_INT) ?: '';
        $this->form('New rental', url('rentals/create'), ['dress_id' => $dressId, 'status' => 'pending']);
    }

    public function store(): void
    {
        [$data, $errors] = $this->validated(0, true);
        if ($errors) {
            $this->form('New rental', url('rentals/create'), $_POST, $errors);
            return;
        }
        Rental::create($data);
        flash('success', 'Rental saved. Total: ' . money($data['total']) . '.');
        redirect('rentals');
    }

    public function editForm(): void
    {
        $rental = Rental::find($this->id()) ?? Router::fail(false, 404, 'Rental not found.');
        $this->form('Edit rental', url('rentals/edit'), $rental);
    }

    public function update(): void
    {
        $id = $this->postId();
        if (!Rental::find($id)) {
            Router::fail(false, 404, 'Rental not found.');
        }
        [$data, $errors] = $this->validated($id, false);
        if ($errors) {
            $this->form('Edit rental', url('rentals/edit'), $_POST + ['rental_id' => $id], $errors);
            return;
        }
        Rental::update($id, $data);
        flash('success', 'Rental updated.');
        redirect('rentals');
    }

    public function delete(): void
    {
        Rental::delete($this->postId());
        flash('success', 'Rental deleted (its fittings were removed too).');
        redirect('rentals');
    }

    /** Customers may cancel their own pending rentals. */
    public function cancel(): void
    {
        $rental = Rental::find($this->postId());
        $allowed = $rental && $rental['status'] === 'pending'
            && (Auth::isAdmin() || (int) $rental['customer_id'] === Auth::id());
        if (!$allowed) {
            Router::fail(false, 403, 'You cannot cancel this rental.');
        }
        Rental::setStatus((int) $rental['rental_id'], 'cancelled');
        flash('success', 'Rental cancelled.');
        redirect('rentals');
    }

    /** Admin quick action (dashboard): confirm, activate, return or cancel a rental. */
    public function status(): void
    {
        $id = $this->postId();
        $status = (string) ($_POST['status'] ?? '');
        if (!Rental::find($id) || !in_array($status, Rental::STATUSES, true)) {
            Router::fail(false, 404, 'Rental not found.');
        }
        Rental::setStatus($id, $status);
        flash('success', "Rental #$id marked as $status.");
        redirect(($_POST['back'] ?? '') === 'admin' ? 'admin' : 'rentals');
    }

    private function form(string $title, string $action, array $old, array $errors = []): void
    {
        $dresses = Dress::rentable();
        // When editing, keep the current dress selectable even if it is unavailable now.
        if (!empty($old['dress_id']) && !in_array((int) $old['dress_id'], array_map('intval', array_column($dresses, 'dress_id')), true)) {
            $current = Dress::find((int) $old['dress_id']);
            if ($current) {
                $dresses[] = $current;
            }
        }
        $this->view('rentals/form', [
            'title' => $title, 'action' => $action, 'old' => $old, 'errors' => $errors,
            'dresses' => $dresses, 'customers' => Auth::isAdmin() ? User::customers() : [],
            'statuses' => Rental::STATUSES,
        ]);
    }

    /** @return array{0: array, 1: array} [data, errors] */
    private function validated(int $exceptId, bool $isNew): array
    {
        $isAdmin = Auth::isAdmin();
        $in = $this->post('dress_id', 'customer_id', 'start_date', 'end_date', 'status');

        $v = new Validator($in);
        $v->required('dress_id', 'Dress')
          ->required('start_date', 'Start date')->date('start_date', 'Start date')
          ->required('end_date', 'End date')->date('end_date', 'End date');

        $dress = ctype_digit($in['dress_id']) ? Dress::find((int) $in['dress_id']) : null;
        if (!$dress) {
            $v->fail('dress_id', 'Choose a valid dress.');
        } elseif ($isNew && !(int) $dress['available']) {
            $v->fail('dress_id', 'This dress is not available for rent.');
        }

        if ($isAdmin) {
            $customerId = ctype_digit($in['customer_id']) ? (int) $in['customer_id'] : 0;
            $c = $customerId ? User::find($customerId) : null;
            if (!$c) {
                $v->fail('customer_id', 'Choose a valid customer.');
            }
            $v->inList('status', 'status', Rental::STATUSES);
            $status = $in['status'];
        } else {
            $customerId = (int) Auth::id();
            $status = 'pending';
        }

        $total = 0.0;
        if ($v->passes()) {
            if ($in['end_date'] < $in['start_date']) {
                $v->fail('end_date', 'End date cannot be before the start date.');
            } elseif ($isNew && $in['start_date'] < date('Y-m-d')) {
                $v->fail('start_date', 'Start date cannot be in the past.');
            } elseif (in_array($status, ['pending', 'confirmed', 'active'], true)
                && Rental::overlaps((int) $dress['dress_id'], $in['start_date'], $in['end_date'], $exceptId)) {
                $v->fail('start_date', 'This dress is already booked for those dates.');
            } else {
                $total = Rental::total((float) $dress['rental_price'], $in['start_date'], $in['end_date']);
            }
        }

        $data = [
            'dress_id'    => (int) $in['dress_id'],
            'customer_id' => $customerId,
            'start_date'  => $in['start_date'],
            'end_date'    => $in['end_date'],
            'total'       => $total,
            'status'      => $status,
        ];
        return [$data, $v->errors()];
    }
}
