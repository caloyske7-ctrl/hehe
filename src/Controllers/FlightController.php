<?php
namespace Lakbay\Controllers;

use Lakbay\Core\View;
use Lakbay\Repositories\FlightRepository;
use Lakbay\Services\SeatLayout;

final class FlightController
{
    public function index(): void
    {
        $flights = (new FlightRepository())->search('', '', '');
        View::render('home', ['flights' => $flights, 'capacity' => SeatLayout::total()]);
    }

    public function search(): void
    {
        $q = ['from' => $_GET['from'] ?? '', 'to' => $_GET['to'] ?? '', 'date' => $_GET['date'] ?? ''];
        $flights = (new FlightRepository())->search($q['from'], $q['to'], $q['date']);
        View::render('flights/index', ['flights' => $flights, 'q' => $q, 'capacity' => SeatLayout::total()]);
    }
}
