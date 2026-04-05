<?php

namespace App\Http\Requests\DamageReports;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDamageReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string', 'max:255'],
            'neighborhood_id' => ['nullable', 'integer', 'exists:neighborhoods,id'],
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'governorate_id' => ['nullable', 'integer', 'exists:governorates,id'],
            'landmark_id' => ['nullable', 'integer', 'exists:landmarks,id'],
            'damage_details' => ['nullable', 'json', 'max:1000'],
            'initial_damage_level' => ['nullable', 'string', 'max:255'],
            'before_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'after_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'ownership_documents' => ['nullable', 'array', 'max:5'],
            'ownership_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}


/*
// IndependentBuilding
            'IndependentBuilding' => ['nullable', 'array'],
            'IndependentBuilding.numberOfFloors' => ['nullable', 'integer', 'min:0'],
            'IndependentBuilding.groundFloorArea' => ['nullable', 'numeric', 'min:0'],
            'IndependentBuilding.commonFloorArea' => ['nullable', 'numeric', 'min:0'],
            'IndependentBuilding.roofType' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.wallType' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.buildingAge' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.damagePercentage' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.damageType' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.damageTypes' => ['nullable', 'array'],
            'IndependentBuilding.isHabitable' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.additionalNotes' => ['nullable', 'string'],
            'IndependentBuilding.propertyType' => ['nullable', 'string', 'max:255'],
            'IndependentBuilding.propertyOwnerName' => ['nullable', 'string', 'max:255'],

            // ApartmentInsideBuilding
            'ApartmentInsideBuilding' => ['nullable', 'array'],
            'ApartmentInsideBuilding.floorNumber' => ['nullable', 'integer'],
            'ApartmentInsideBuilding.apartmentNumber' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.propertyArea' => ['nullable', 'numeric', 'min:0'],
            'ApartmentInsideBuilding.propertyType' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.propertyOwnerName' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.usageType' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.mainBuildingDamage' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.mainBuildingAge' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.damageType' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.damageTypes' => ['nullable', 'array'],
            'ApartmentInsideBuilding.damagePercentage' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.isHabitable' => ['nullable', 'string', 'max:255'],
            'ApartmentInsideBuilding.additionalNotes' => ['nullable', 'string'],

            // ResidentialBuilding
            'ResidentialBuilding' => ['nullable', 'array'],
            'ResidentialBuilding.floorsCount' => ['nullable', 'integer', 'min:0'],
            'ResidentialBuilding.groundFloorArea' => ['nullable', 'numeric', 'min:0'],
            'ResidentialBuilding.commonFloorArea' => ['nullable', 'numeric', 'min:0'],
            'ResidentialBuilding.apartmentsPerFloor' => ['nullable', 'integer', 'min:0'],
            'ResidentialBuilding.propertyType' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.propertyOwnerName' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.buildingAge' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.usageType' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.otherUsageType' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.collapsedFloors' => ['nullable', 'integer', 'min:0'],
            'ResidentialBuilding.partialCollapses' => ['nullable', 'integer', 'min:0'],
            'ResidentialBuilding.criticalColumnDamage' => ['nullable', 'boolean'],
            'ResidentialBuilding.criticalShearWallDamage' => ['nullable', 'boolean'],
            'ResidentialBuilding.criticalRoofBelts' => ['nullable', 'boolean'],
            'ResidentialBuilding.damageType' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.damageTypes' => ['nullable', 'array'],
            'ResidentialBuilding.unusableFloors' => ['nullable', 'integer', 'min:0'],
            'ResidentialBuilding.damagePercentage' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.isHabitable' => ['nullable', 'string', 'max:255'],
            'ResidentialBuilding.additionalNotes' => ['nullable', 'string'],
            'ResidentialBuilding.MixedUsage' => ['nullable', 'array'],
            'ResidentialBuilding.MixedUsage.floors' => ['nullable', 'array'],
            'ResidentialBuilding.MixedUsage.floors.ground' => ['boolean'],
            'ResidentialBuilding.MixedUsage.floors.mezzanine' => ['boolean'],
            'ResidentialBuilding.MixedUsage.floors.roof' => ['boolean'],
            'ResidentialBuilding.MixedUsage.units' => ['nullable', 'array'],
            'ResidentialBuilding.MixedUsage.units.ground' => ['array'],
            'ResidentialBuilding.MixedUsage.units.mezzanine' => ['array'],
            'ResidentialBuilding.MixedUsage.units.roof' => ['array'],

            // tower
            'tower' => ['nullable', 'array'],
            'tower.totalFloors' => ['nullable', 'integer', 'min:0'],
            'tower.groundFloorArea' => ['nullable', 'numeric', 'min:0'],
            'tower.commonFloorArea' => ['nullable', 'numeric', 'min:0'],
            'tower.unitsCount' => ['nullable', 'integer', 'min:0'],
            'tower.propertyType' => ['nullable', 'string', 'max:255'],
            'tower.propertyOwnerName' => ['nullable', 'string', 'max:255'],
            'tower.buildingAge' => ['nullable', 'string', 'max:255'],
            'tower.usageType' => ['nullable', 'string', 'max:255'],
            'tower.otherUsageType' => ['nullable', 'string', 'max:255'],
            'tower.collapsedFloors' => ['nullable', 'integer', 'min:0'],
            'tower.partialCollapses' => ['nullable', 'integer', 'min:0'],
            'tower.criticalColumnDamage' => ['nullable', 'boolean'],
            'tower.criticalShearWallDamage' => ['nullable', 'boolean'],
            'tower.criticalRoofBelts' => ['nullable', 'boolean'],
            'tower.unusableFloors' => ['nullable', 'integer', 'min:0'],
            'tower.damageType' => ['nullable', 'string', 'max:255'],
            'tower.damageTypes' => ['nullable', 'array'],
            'tower.damagePercentage' => ['nullable', 'string', 'max:255'],
            'tower.isHabitable' => ['nullable', 'string', 'max:255'],
            'tower.additionalNotes' => ['nullable', 'string'],
            'tower.MixedUsage' => ['nullable', 'array'],
            'tower.MixedUsage.floors' => ['nullable', 'array'],
            'tower.MixedUsage.floors.ground' => ['boolean'],
            'tower.MixedUsage.floors.mezzanine' => ['boolean'],
            'tower.MixedUsage.floors.roof' => ['boolean'],
            'tower.MixedUsage.units' => ['nullable', 'array'],
            'tower.MixedUsage.units.ground' => ['array'],
            'tower.MixedUsage.units.mezzanine' => ['array'],
            'tower.MixedUsage.units.roof' => ['array'],

            // compHouse
            'compHouse' => ['nullable', 'array'],
            'compHouse.propertyArea' => ['nullable', 'numeric', 'min:0'],
            'compHouse.propertyType' => ['nullable', 'string', 'max:255'],
            'compHouse.propertyOwnerName' => ['nullable', 'string', 'max:255'],
            'compHouse.buildingAge' => ['nullable', 'string', 'max:255'],
            'compHouse.damageType' => ['nullable', 'string', 'max:255'],
            'compHouse.damageTypes' => ['nullable', 'array'],
            'compHouse.damagePercentage' => ['nullable', 'string', 'max:255'],
            'compHouse.isHabitable' => ['nullable', 'string', 'max:255'],
            'compHouse.additionalNotes' => ['nullable', 'string'],

            // additionalBuildings
            'additionalBuildings' => ['nullable', 'array'],
            'additionalBuildings.roomType' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.otherRoomType' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.propertyArea' => ['nullable', 'numeric', 'min:0'],
            'additionalBuildings.floorsCount' => ['nullable', 'integer', 'min:0'],
            'additionalBuildings.commonFloorArea' => ['nullable', 'numeric', 'min:0'],
            'additionalBuildings.constructionType' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.propertyType' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.propertyOwnerName' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.buildingAge' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.damageType' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.damageTypes' => ['nullable', 'array'],
            'additionalBuildings.damagePercentage' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.isHabitable' => ['nullable', 'string', 'max:255'],
            'additionalBuildings.additionalNotes' => ['nullable', 'string'],
        
*/