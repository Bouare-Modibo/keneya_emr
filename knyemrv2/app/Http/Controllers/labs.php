public function insertlabs(Request $request) {
    try {
        $patient_id = $request->patient_id;
        $patient = Patient::find($patient_id);

        if (!$patient) {
            return back()->with("error", "Patient non trouvé");
        }

        $payment_method = $patient->payment_method;
        $user_id = $request->user()->id;
        $labIds = $request->input('lab_id', []);

        foreach ($labIds as $service_id) {
            DB::transaction(function () use ($service_id, $patient_id, $user_id, $payment_method) {
                $service = Service::find($service_id);

                if (!$service) {
                    return back()->with("error", "Service non trouvé");
                }

                // Treat "Cash" as an insurance type with a default price
                $insuranceType = InsuranceType::where('name', $payment_method)->first();

                if (!$insuranceType) {
                    return back()->with("error", "Type d'assurance non trouvé");
                }

                $price = $service->insuranceTypes()->where('name', $payment_method)->value('price');

                if (!$price) {
                    return back()->with("error", "Prix du service non trouvé pour ce type de paiement");
                }

                Bill::create([
                    'service_id' => $service_id,
                    'patient_id' => $patient_id,
                    'user_id' => $user_id,
                    'price' => $price,
                    'pay_status' => ($payment_method == "Cash") ? 0 : 1, // Set pay_status to 1 if payment method is not "Cash"
                    'delete_status' => 0,
                    'payment_method' => $payment_method,
                ]);

                LabRequest::create([
                    'service_id' => $service_id,
                    'patient_id' => $patient_id,
                    'user_id' => $user_id,
                    'payment_method' => $payment_method,
                    'status' => 0,
                    'delete_status' => 0,
                    'upload_status' => 0,
                    'pending_status' => 0,
                ]);

                if (!Bill_temp::where('patient_id', $patient_id)->exists()) {
                    DB::table('bill_temps')->updateOrInsert(
                        ['patient_id' => $patient_id],
                        ['created_at' => now()]
                    );
                }

                LabTemp::updateOrCreate(
                    ['patient_id' => $patient_id],
                    ['user_id' => $user_id, 'status' => 0, 'created_at' => now()]
                );
            });
        }

        return back()->with("message", "L'examen a été envoyé avec succès");

    } catch (\Exception $e) {
        return back()->with("error", "Une erreur s'est produite lors du traitement de la demande : " . $e->getMessage());
    }
}