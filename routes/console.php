<?php

use Illuminate\Support\Facades\Schedule;

// Mengedaluwarsakan pesanan yang tidak dibayar dan mengembalikan stoknya
Schedule::command('orders:expire')->everyMinute()->withoutOverlapping();
