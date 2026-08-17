<?php

namespace App\Filament\Teacher\Resources\QuestionBanks\Pages;

use App\Filament\Teacher\Resources\QuestionBanks\QuestionBankResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuestionBank extends EditRecord
{
    protected static string $resource = QuestionBankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
