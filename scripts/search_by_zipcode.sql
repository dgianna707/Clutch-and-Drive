SELECT
	v.vehicle_id,
	v.brand,
	v.model,
	v.vehicle_year,
	v.mileage,
	v.exterior_color,
	v.interior_color,
	v.seating_capacity,
	v.price,
	v.body_style,
	v.fuel_type,
	v.drivetrain,
	v.transmission,
	v.is_available,
	fv.mpg,
	ev.vehicle_range,
	s.store_name,
	s.street_number,
	s.street_name,
	s.city,
	s.state,
	s.zip_code
FROM VEHICLE v
JOIN STORE s ON v.store_id = s.store_id
LEFT JOIN FUEL_VEHICLE fv ON v.vehicle_id = fv.vehicle_id
LEFT JOIN ELECTRIC_VEHICLE ev ON v.vehicle_id = ev.vehicle_id
WHERE s.zip_code = ?
ORDER BY v.price ASC