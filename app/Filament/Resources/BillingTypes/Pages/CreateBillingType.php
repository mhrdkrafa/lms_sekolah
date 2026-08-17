<?php

namespace App\Filament\Resources\BillingTypes\Pages;

use App\Filament\Resources\BillingTypes\BillingTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBillingType extends CreateRecord
{
    protected static string $resource = BillingTypeResource::class;
}
