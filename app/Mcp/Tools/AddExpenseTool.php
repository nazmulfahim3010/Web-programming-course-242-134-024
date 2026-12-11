<?php

namespace App\Mcp\Tools;

use App\Models\Expense;
use App\Support\ExpenseRules;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('add_expense')]
#[Description('Record an expense (in BDT) against one of the farmer\'s plots, optionally tied to a crop on that plot. Use list_plots / list_crops first to get valid ids.')]
#[IsReadOnly(false)]
class AddExpenseTool extends Tool
{
    public function handle(Request $request): Response
    {
        $user = $request->user();

        // default the date to today so "I bought fertiliser" works without a date
        $request->merge(['spent_on' => $request->get('spent_on') ?: now()->toDateString()]);

        $data = $request->validate(
            ExpenseRules::for($user->id, $request->get('plot_id')),
            ExpenseRules::messages(),
        );

        $expense = $user->expenses()->create($data)->load('plot', 'crop');

        return Response::json([
            'saved' => true,
            'expense' => [
                'id' => $expense->id,
                'plot' => $expense->plot->name,
                'crop' => $expense->crop?->name,
                'category' => $expense->category,
                'description' => $expense->description,
                'amount' => (float) $expense->amount,
                'spent_on' => $expense->spent_on->toDateString(),
            ],
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'plot_id' => $schema->integer()->description('Id of one of the farmer\'s plots (from list_plots).')->required(),
            'crop_id' => $schema->integer()->description('Optional crop id on that plot (from list_crops).'),
            'category' => $schema->string()->enum(array_keys(Expense::CATEGORIES))->description('Expense category.')->required(),
            'amount' => $schema->number()->description('Amount in BDT, greater than 0.')->required(),
            'spent_on' => $schema->string()->description('Date as YYYY-MM-DD. Defaults to today.'),
            'description' => $schema->string()->description('Short note, e.g. "Urea 50 kg".'),
        ];
    }
}
