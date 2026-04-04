<?php

namespace App\Http\Requests\DamageReports;

use Illuminate\Foundation\Http\FormRequest;

class CreateDamageReportRequest extends FormRequest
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
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'address' => ['required', 'string', 'max:255'],
            'neighborhood_id' => ['required', 'integer', 'exists:neighborhoods,id'],
            'municipality_id' => ['required', 'integer', 'exists:municipalities,id'],
            'governorate_id' => ['required', 'integer', 'exists:governorates,id'],
            'landmark_id' => ['required', 'integer', 'exists:landmarks,id'],
            'damage_details' => ['required', 'json'],
            'before_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'after_damage_image' => ['nullable', 'file', 'image', 'max:5120'],
            'ownership_documents' => ['nullable', 'array', 'max:5'],
            'ownership_documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }
}



/*
 // IndependentBuilding
            'Independent_building' => ['required_if:building_type,Independent_building', 'array'],
            'Independent_building.number_of_floors' => ['nullable', 'integer', 'min:0'],
            'Independent_building.ground_floor_area' => ['nullable', 'numeric', 'min:0'],
            'Independent_building.common_floor_area' => ['nullable', 'numeric', 'min:0'],
            'Independent_building.roof_type' => ['nullable', 'string', 'max:255'],
            'Independent_building.wall_type' => ['nullable', 'string', 'max:255'],
            'Independent_building.building_age' => ['nullable', 'string', 'max:255'],
            'Independent_building.damage_percentage' => ['nullable', 'string', 'max:255'],
            'Independent_building.damage_type' => ['nullable', 'string', 'max:255'],
            'Independent_building.damage_types' => ['nullable', 'array'],
            'Independent_building.is_habitable' => ['nullable', 'string', 'max:255'],
            'Independent_building.additional_notes' => ['nullable', 'string'],
            'Independent_building.property_type' => ['nullable', 'string', 'max:255'],
            'Independent_building.property_owner_name' => ['nullable', 'string', 'max:255'],

            // ApartmentInsideBuilding
            'Apartment_inside_building' => ['required_if:building_type,Apartment_inside_building', 'array'],
            'Apartment_inside_building.floor_number' => ['nullable', 'integer'],
            'Apartment_inside_building.apartment_number' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.property_area' => ['nullable', 'numeric', 'min:0'],
            'Apartment_inside_building.property_type' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.property_owner_name' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.usage_type' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.main_building_damage' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.main_building_age' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.damage_type' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.damage_types' => ['nullable', 'array'],
            'Apartment_inside_building.damage_percentage' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.is_habitable' => ['nullable', 'string', 'max:255'],
            'Apartment_inside_building.additional_notes' => ['nullable', 'string'],

            // Residential Building
            'Residential_building' => ['required_if:building_type,Residential_building', 'array'],
            'Residential_building.floors_count' => ['nullable', 'integer', 'min:0'],
            'Residential_building.ground_floor_area' => ['nullable', 'numeric', 'min:0'],
            'Residential_building.common_floor_area' => ['nullable', 'numeric', 'min:0'],
            'Residential_building.apartments_per_floor' => ['nullable', 'integer', 'min:0'],
            'Residential_building.property_type' => ['nullable', 'string', 'max:255'],
            'Residential_building.property_owner_name' => ['nullable', 'string', 'max:255'],
            'Residential_building.building_age' => ['nullable', 'string', 'max:255'],
            'Residential_building.usage_type' => ['nullable', 'string', 'max:255'],
            'Residential_building.other_usage_type' => ['nullable', 'string', 'max:255'],
            'Residential_building.collapsed_floors' => ['nullable', 'integer', 'min:0'],
            'Residential_building.partial_collapses' => ['nullable', 'integer', 'min:0'],
            'Residential_building.critical_column_damage' => ['nullable', 'boolean'],
            'Residential_building.critical_shear_wall_damage' => ['nullable', 'boolean'],
            'Residential_building.critical_roof_belts' => ['nullable', 'boolean'],
            'Residential_building.damage_type' => ['nullable', 'string', 'max:255'],
            'Residential_building.damage_types' => ['nullable', 'array'],
            'Residential_building.unusable_floors' => ['nullable', 'integer', 'min:0'],
            'Residential_building.damage_percentage' => ['nullable', 'string', 'max:255'],
            'Residential_building.is_habitable' => ['nullable', 'string', 'max:255'],
            'Residential_building.additional_notes' => ['nullable', 'string'],
            'Residential_building.mixed_usage' => ['nullable', 'array'],
            'Residential_building.mixed_usage_floors' => ['nullable', 'array'],
            'Residential_building.mixed_usage_floors_ground' => ['boolean'],
            'Residential_building.mixed_usage_floors_mezzanine' => ['boolean'],
            'Residential_building.mixed_usage_floors_roof' => ['boolean'],
            'Residential_building.mixed_usage_units' => ['nullable', 'array'],
            'Residential_building.mixed_usage_units_ground' => ['array'],
            'Residential_building.mixed_usage_units_mezzanine' => ['array'],
            'Residential_building.mixed_usage_units_roof' => ['array'],

            // tower
            'tower' => ['required_if:building_type,tower', 'array'],
            'tower.total_floors' => ['nullable', 'integer', 'min:0'],
            'tower.ground_floor_area' => ['nullable', 'numeric', 'min:0'],
            'tower.common_floor_area' => ['nullable', 'numeric', 'min:0'],
            'tower.units_count' => ['nullable', 'integer', 'min:0'],
            'tower.property_type' => ['nullable', 'string', 'max:255'],
            'tower.property_owner_name' => ['nullable', 'string', 'max:255'],
            'tower.building_age' => ['nullable', 'string', 'max:255'],
            'tower.usage_type' => ['nullable', 'string', 'max:255'],
            'tower.other_usage_type' => ['nullable', 'string', 'max:255'],
            'tower.collapsed_floors' => ['nullable', 'integer', 'min:0'],
            'tower.partial_collapses' => ['nullable', 'integer', 'min:0'],
            'tower.critical_column_damage' => ['nullable', 'boolean'],
            'tower.critical_shear_wall_damage' => ['nullable', 'boolean'],
            'tower.critical_roof_belts' => ['nullable', 'boolean'],
            'tower.unusable_floors' => ['nullable', 'integer', 'min:0'],
            'tower.damage_type' => ['nullable', 'string', 'max:255'],
            'tower.damage_types' => ['nullable', 'array'],
            'tower.damage_percentage' => ['nullable', 'string', 'max:255'],
            'tower.is_habitable' => ['nullable', 'string', 'max:255'],
            'tower.additional_notes' => ['nullable', 'string'],
            'tower.mixed_usage' => ['nullable', 'array'],
            'tower.mixed_usage.floors' => ['nullable', 'array'],
            'tower.mixed_usage.floors.ground' => ['boolean'],
            'tower.mixed_usage.floors.mezzanine' => ['boolean'],
            'tower.mixed_usage.floors.roof' => ['boolean'],
            'tower.mixed_usage.units' => ['nullable', 'array'],
            'tower.mixed_usage.units.ground' => ['array'],
            'tower.mixed_usage.units.mezzanine' => ['array'],
            'tower.mixed_usage.units.roof' => ['array'],

            // compHouse
            'compHouse' => ['required_if:building_type,compHouse', 'array'],
            'compHouse.property_area' => ['nullable', 'numeric', 'min:0'],
            'compHouse.property_type' => ['nullable', 'string', 'max:255'],
            'compHouse.property_owner_name' => ['nullable', 'string', 'max:255'],
            'compHouse.building_age' => ['nullable', 'string', 'max:255'],
            'compHouse.damage_type' => ['nullable', 'string', 'max:255'],
            'compHouse.damage_types' => ['nullable', 'array'],
            'compHouse.damage_percentage' => ['nullable', 'string', 'max:255'],
            'compHouse.is_habitable' => ['nullable', 'string', 'max:255'],
            'compHouse.additional_notes' => ['nullable', 'string'],

            // additionalBuildings
            'additional_buildings' => ['required_if:building_type,additional_buildings', 'array'],
            'additional_buildings.room_type' => ['nullable', 'string', 'max:255'],
            'additional_buildings.other_room_type' => ['nullable', 'string', 'max:255'],
            'additional_buildings.property_area' => ['nullable', 'numeric', 'min:0'],
            'additional_buildings.floors_count' => ['nullable', 'integer', 'min:0'],
            'additional_buildings.common_floor_area' => ['nullable', 'numeric', 'min:0'],
            'additional_buildings.construction_type' => ['nullable', 'string', 'max:255'],
            'additional_buildings.property_type' => ['nullable', 'string', 'max:255'],
            'additional_buildings.property_owner_name' => ['nullable', 'string', 'max:255'],
            'additional_buildings.building_age' => ['nullable', 'string', 'max:255'],
            'additional_buildings.damage_type' => ['nullable', 'string', 'max:255'],
            'additional_buildings.damage_types' => ['nullable', 'array'],
            'additional_buildings.damage_percentage' => ['nullable', 'string', 'max:255'],
            'additional_buildings.is_habitable' => ['nullable', 'string', 'max:255'],
            'additional_buildings.additional_notes' => ['nullable', 'string'],
        
*/
