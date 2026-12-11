<?php

namespace App\Mcp\Tools;

use App\Models\Crop;
use App\Models\Harvest;
use App\Support\HarvestRules;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('record_harvest')]
#[Description('Record a harvest / sale for one of the farmer\'s crops: quantity, unit and price per unit in BDT. Income = quantity x price_per_unit. Use list_crops first to get the crop id.')]
#[IsReadOnly(false)]
class RecordHarvestTool extends Tool
{
    public function handle(Request $request): Response
    {
        $user = $request->user();

        $request->merge(['harvested_on' => $request->get('harvested_on') ?: now()->toDateString(), 'unit' => $request->get('unit') ?: 'kg']);

        $data = $request->validate(HarvestRules::for($user->id), HarvestRules::messages());

        $crop = Crop::findOrFail($data['crop_id']);
        $markHarvested = (bool) ($data['mark_harvested'] ?? false);
        unset($data['mark_harvested']);

        $harvest = $user->harvests()->create($data + ['plot_id' => $crop->plot_id]);

        if ($markHarvested) {
            $crop->update(['status' => 'harvested']);
        }

        return Response::json([
            'saved' => true,
            'harvest' => [
                'id' => $harvest->id,
                'crop' => $crop->name,
                'plot' => $crop->plot->name,
                'quantity' => (float) $harvest->quantity,
                'unit' => $harvest->unit,
                'price_per_unit' => (float) $harvest->price_per_unit,
                'total_income' => (float) $harvest->total(),
                'buyer' => $harvest->buyer_name,
                'harvested_on' => $harvest->harvested_on->toDateString(),
                'crop_marked_harvested' => $markHarvested,
            ],
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'crop_id' => $schema->integer()->description('Id of one of the farmer\'s crops (from list_crops).')->required(),
            'quantity' => $schema->number()->description('Quantity sold or harvested, greater than 0.')->required(),
            'unit' => $schema->string()->enum(array_keys(Harvest::UNITS))->description('Unit of the quantity. Defaults to kg.'),
            'price_per_unit' => $schema->number()->description('Price per unit in BDT.')->required(),
            'buyer_name' => $schema->string()->description('Who bought it (optional).'),
            'harvested_on' => $schema->string()->description('Date as YYYY-MM-DD. Defaults to today.'),
            'notes' => $schema->string()->description('Optional note.'),
            'mark_harvested' => $schema->boolean()->description('Set true to also mark the crop as harvested.'),
        ];
    }
}
