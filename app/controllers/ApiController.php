<?php
declare(strict_types=1);

/** JSON endpoints used by public/js/app.js through fetch(). */
class ApiController extends Controller
{
    /** GET api/dresses?q=&size=&color=&available=1  -> live search */
    public function dresses(): void
    {
        $rows = Dress::search(
            trim((string) ($_GET['q'] ?? '')),
            trim((string) ($_GET['size'] ?? '')),
            trim((string) ($_GET['color'] ?? '')),
            !empty($_GET['available'])
        );
        $items = array_map(fn(array $d) => [
            'dress_id'     => (int) $d['dress_id'],
            'name'         => $d['name'],
            'size'         => $d['size'],
            'color'        => $d['color'],
            'rental_price' => (float) $d['rental_price'],
            'price_label'  => money($d['rental_price']),
            'available'    => (bool) $d['available'],
            'description'  => $d['description'],
            'image_url'    => Dress::imageUrl($d['image']),
        ], $rows);
        $this->json(['ok' => true, 'count' => count($items), 'items' => $items]);
    }

    /** POST api/dresses/toggle (dress_id) -> flips availability (admin) */
    public function toggle(): void
    {
        $id = filter_var($_POST['dress_id'] ?? null, FILTER_VALIDATE_INT);
        $dress = $id ? Dress::find($id) : null;
        if (!$dress) {
            $this->json(['ok' => false, 'error' => 'Dress not found.'], 404);
        }
        $new = (int) $dress['available'] ? 0 : 1;
        Dress::setAvailable((int) $id, $new);
        $this->json(['ok' => true, 'dress_id' => (int) $id, 'available' => (bool) $new]);
    }

    /** GET api/quote?dress_id=&start_date=&end_date= -> live price + clash check */
    public function quote(): void
    {
        $id    = filter_input(INPUT_GET, 'dress_id', FILTER_VALIDATE_INT);
        $start = (string) ($_GET['start_date'] ?? '');
        $end   = (string) ($_GET['end_date'] ?? '');

        $v = new Validator(['start_date' => $start, 'end_date' => $end]);
        $v->required('start_date', 'Start date')->date('start_date', 'Start date')
          ->required('end_date', 'End date')->date('end_date', 'End date');
        $dress = $id ? Dress::find($id) : null;

        if (!$dress || !$v->passes() || $end < $start) {
            $this->json(['ok' => false, 'error' => 'Choose a dress and a valid date range.'], 422);
        }
        $this->json([
            'ok'          => true,
            'days'        => Rental::days($start, $end),
            'total'       => Rental::total((float) $dress['rental_price'], $start, $end),
            'total_label' => money(Rental::total((float) $dress['rental_price'], $start, $end)),
            'booked'      => Rental::overlaps((int) $id, $start, $end),
        ]);
    }
}
