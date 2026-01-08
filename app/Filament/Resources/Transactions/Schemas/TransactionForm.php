<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Department;
use App\Models\Transaction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use function Laravel\Prompts\select;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->default(fn() => 'TRX'. mt_rand(10000, 99999)),
                select::make('user_id')
                    ->required()
                    ->relationship('users', 'name'),
                TextInput::make('payment_status')
                    ->readonly()
                    ->default('pending'),
                Fieldset::make('Department')
                    ->schema([
                        Select::make('department_id')
                        ->required()
                        ->label('Department Name & Semester')
                        ->options (Department::query()->get()->mapWithKeys(function ($department)
                        {
                            return [
                                $department->id => $department->name. ' - semester '. $department->semester
                            ];
                        })->toArray())
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set){
                            if ($department = Department::find($state))
                            {
                                $set('department_cost', $department->cost);
                            }else{
                                $set('department_cost', null);
                            }
                        }),
                           TextInput::make('department_cost')
                               ->label('Cost')
                               ->disabled(),
                    ]),
             
        ]);
    }
}
