<?php
$productCategories = [
    'agriculture' => ['Agriculture', ['pump-casting-parts', 'machined-parts', 'forged-rings-bushes-washers']],
    'automobile' => ['Automobile', ['machined-parts', 'forged-rings-bushes-washers', 'fabricated-parts']],
    'defence' => ['Defence', ['machined-parts', 'fabricated-parts']],
    'equipment-spares' => ['Equipment Spares', ['boiler-parts', 'fabricated-parts', 'camlock-couplings', 'machined-parts']],
    'industrial-valves' => ['Industrial Valves', ['valve-casting-parts', 'hydrant-valves', 'forged-flanges']],
    'hydraulics' => ['Hydraulics', ['pump-casting-parts', 'valve-casting-parts', 'machined-parts']],
    'oil-gas' => ['Oil & Gas', ['forged-flanges', 'camlock-couplings', 'valve-casting-parts']],
];
$productFamilies = [
    'camlock-couplings' => ['Camlock Couplings', 'Specify the mating connection, coupling size and service medium.'],
    'hydrant-valves' => ['Hydrant Valves', 'Include the inlet and outlet interfaces and required testing.'],
    'forged-flanges' => ['Forged Flanges', 'Share the flange drawing, bolt pattern and material requirement.'],
    'boiler-parts' => ['Boiler Parts', 'Identify the assembly, service conditions and inspection requirements.'],
    'pump-casting-parts' => ['Pump Casting Parts', 'Mark mating faces, passages and machined features on the drawing.'],
    'valve-casting-parts' => ['Valve Casting Parts', 'Specify the body geometry, seating interfaces and required checks.'],
    'forged-rings-bushes-washers' => ['Forged Rings, Bushes & Washers', 'Provide inner and outer diameters, thickness and machining allowances.'],
    'fabricated-parts' => ['Fabricated Parts', 'Share the assembly drawing, joint details and finishing requirements.'],
    'machined-parts' => ['Machined Parts', 'Mark the datum surfaces, critical fits and surface finish.'],
];

$categoryDetails = [
    'agriculture' => [
        'summary' => 'Cast housings, hubs and bearing supports for farm equipment.',
        'application' => 'A tractor transmission housing carries shafts and bearings. On a disc harrow, a smaller bearing support locates the rotating shaft against the implement frame. For either enquiry, show the mating part and the faces used to position it.',
        'enquiry' => 'Send the latest drawing, material grade, trial quantity and expected batch size. For a replacement, include a photo of the installed part, the equipment model and any dimensions you can verify. Tell us when the parts are needed for assembly or the next field season.',
        'alt' => 'Five example agricultural castings on a workshop table',
    ],
    'automobile' => [
        'summary' => 'Housings, bushes and machined interfaces for vehicle assemblies.',
        'application' => 'For a transmission housing or hub, the position of a bearing seat matters as much as its diameter. Mark the reference face and identify the shaft, cover or bearing that mates with it.',
        'enquiry' => 'Share the prototype quantity and expected production volume separately. Identify the drawing revision and any sample approval or inspection records your purchasing team requires.',
        'alt' => 'Automotive transmission housing and hub',
    ],
    'defence' => [
        'summary' => 'Drawing-based enquiries for support equipment and vehicle fittings.',
        'application' => 'For non-weapon support equipment, examples include enclosure covers, mounting brackets and maintenance fixtures. Show how the component attaches to the vehicle, cabinet or work station.',
        'enquiry' => 'Identify mounting-hole positions, finish and mating envelopes. Include any buyer-specific documentation requirements when requesting a feasibility review.',
        'alt' => 'Field equipment enclosure and mounting hardware',
    ],
    'equipment-spares' => [
        'summary' => 'Replacement bushes, fittings and housings for plant maintenance.',
        'application' => 'A spare must fit the equipment already in service. Identify the assembly and show which faces locate the part. A photograph of the installed component helps explain the orientation.',
        'enquiry' => 'Include the equipment reference, drawing or sample dimensions, quantity and required delivery date. Flag worn surfaces so their measured size is reviewed before machining.',
        'alt' => 'Replacement sprockets, bushes and shafts',
    ],
    'industrial-valves' => [
        'summary' => 'Valve bodies, covers and flanges for flow-control assemblies.',
        'application' => 'A valve body joins the pipeline to the seat and closure. The cover joint, stem bore and pipe connections each have a different mating surface. Identify the exact item on the assembly drawing.',
        'enquiry' => 'Specify the body material, end connections and machining scope. If inspection or testing is part of the order, supply the applicable procedure and acceptance criteria.',
        'alt' => 'Industrial valves and handwheels',
    ],
    'hydraulics' => [
        'summary' => 'Ported bodies, pump housings and machined hydraulic components.',
        'application' => 'A hydraulic body can combine several port threads, seal grooves and mounting faces. A sectional drawing helps identify which passages connect and which openings receive plugs.',
        'enquiry' => 'List the fluid, port and seal specifications, surface finishes and cleanliness requirements. State whether you need a machined body or an assembly with testing.',
        'alt' => 'Hydraulic cylinder and ported manifold',
    ],
    'oil-gas' => [
        'summary' => 'Flanges, couplings and valve components for piping equipment.',
        'application' => 'For a pipeline flange or valve body, begin with the line interface. Matching the nominal bore alone does not define the bolt pattern, facing or mating connection.',
        'enquiry' => 'Include the project specification, service medium, material grade and required traceability. Identify any inspection hold points and records needed with delivery.',
        'alt' => 'Flanged pipe joint and elbow in an industrial installation',
    ],
];
