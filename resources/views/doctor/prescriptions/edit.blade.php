@include('doctor.prescriptions._form', [
    'prescription' => $prescription,
    'medicines' => $medicines,
    'previousMedicineItems' => $previousMedicineItems,
])
