<?php

namespace App\Http\Controllers;

use App\Models\TuitionStudent;
use App\Models\TuitionSchedule;
use App\Models\TuitionAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TuitionController extends Controller
{
    /**
     * Show the enrollment form
     */
    public function enrollment()
    {
        $schedules = TuitionSchedule::active()->get();
        
        $option1Schedules = $schedules->where('tuition_option', 'option1');
        $option2Schedules = $schedules->where('tuition_option', 'option2');

        return view('tuition.enrollment', compact('option1Schedules', 'option2Schedules'));
    }

    /**
     * Process the enrollment form submission
     */
    public function enroll(Request $request)
    {
        $validated = $request->validate([
            'child_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'class_level' => 'required|string|max:100',
            'parent_guardian' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'subjects' => 'required|array|min:1',
            'subjects.*' => 'in:English Language,Science,Mathematics,Social Studies',
            'payment_option' => 'required|in:option1,option2',
            'terms_and_conditions' => 'required|accepted',
        ]);

        // Validate subjects based on payment option
        if ($request->payment_option === 'option1') {
            // Option 1: English Language and Mathematics only
            $allowed = ['English Language','Science', 'Mathematics'];
            foreach ($request->subjects as $subject) {
                if (!in_array($subject, $allowed)) {
                    return back()->withErrors(['subjects' => 'Option 1 only includes English Language,Science and Mathematics.']);
                }
            }
        }

        // Generate payment reference
        $paymentRef = 'TUITION-' . strtoupper(Str::random(10));

        // Calculate amount based on option
        $amount = $request->payment_option === 'option1' ? 1000.00 : 1500.00;

        // Create student record
        $student = TuitionStudent::create([
            'child_name' => $validated['child_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'class_level' => $validated['class_level'],
            'parent_guardian' => $validated['parent_guardian'],
            'phone_number' => $validated['phone_number'],
            'location' => $validated['location'],
            'subjects' => json_encode($validated['subjects']),
            'payment_option' => $validated['payment_option'],
            'amount_paid' => 0,
            'payment_status' => 'pending',
            'payment_reference' => $paymentRef,
            'terms_accepted' => now()->toDateTimeString(),
            'terms_and_conditions' => true,
            'status' => 'pending',
        ]);

        //////////////////NOTIFY SIR JOE///////////////////////
        $enrolledSubjects = json_decode($student->subjects);
        $message = "NEW ENROLLMENT\n\nChild: " . $validated['child_name'] . "\n";
        $message .= "Class: " . $validated['class_level'] . "\n";
        $message .= "Subjects: " . implode(', ', $enrolledSubjects) . "\n";
        $message .= "Parent: " . $validated['parent_guardian'] . "\n";
        $message .= "Phone: " . $validated['phone_number'] . "\n";
        $message .= "Location: " . $validated['location'] . "\n";
        $message .= "Plan: " . ($validated['payment_option'] === 'option1' ? 'Basic (GHS 1,000)' : 'Full (GHS 1,500)') . "\n";
        $message .= "Ref: " . $paymentRef;
        
        //  //sms alert
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
            CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query([
                'sender' => 'TUITION',
                'message' => $message,
                'recipients' => ['0543049600'],
                // When sending SMS to Nigerian recipients, specify the use_case field
                // 'use_case' => 'transactional'
            ]),
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        ////////////////////////////////////////////////////////

        ////////////////NOTIFY PARENT/CHILD/////////////////////
      
        $subjectList = implode(', ', $enrolledSubjects);
        $planName = $student->payment_option == 'option1' ? 'Basic (GHS 1,000)' : 'Full (GHS 1,500)';
        $scheduleInfo = $student->payment_option == 'option1' 
            ? "Sat: English 4-6PM\nSun: Math 4-6PM"
            : "Wednesday:5PM-7PM\nSat: English 10AM-11AM\nSat: Math 11AM-12PM";
        
        $messages = "🎓 FOCUS HOME BASED EXTRA TUITION\n\n";
        $messages .= "Dear Parent/Guardian,\n\n";
        $messages .= "✅ Enrollment Confirmed!\n\n";
        $messages .= "Student: " . $student->child_name . "\n";
        $messages .= "Class: " . $student->class_level . "\n";
        $messages .= "Subjects: " . $subjectList . "\n";
        $messages .= "Plan: " . $planName . "\n\n";
        $messages .= "📅 Schedule:\n" . $scheduleInfo . "\n\n";
        $messages .= "💰 Payment: " . $planName . "\n";
        $messages .= "Ref: " . $student->payment_reference . "\n\n";
        $messages .= "📞 Questions? Call: 0543049600";
        
        
         //sms alert
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
            CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query([
                'sender' => 'TUITION',
                'message' => $messages,
                'recipients' => [$student->phone_number],
                // When sending SMS to Nigerian recipients, specify the use_case field
                // 'use_case' => 'transactional'
            ]),
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        // Redirect to success page - admin will update payment when cash is received
        return redirect()->route('tuition.success', ['reference' => $paymentRef])
            ->with('success', 'Enrollment successful! Please proceed to the admin office with your payment or contact us for mobile money details.')
            ->with('student', $student);
    }

    /**
     * Show payment page
     */
    public function payment(Request $request)
    {
        $reference = $request->get('reference');
        $student = TuitionStudent::where('payment_reference', $reference)->firstOrFail();

        $amount = $student->payment_option === 'option1' ? 1000.00 : 1500.00;

        return view('tuition.payment', compact('student', 'amount'));
    }

    /**
     * Process payment (mock implementation)
     */
    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:tuition_students,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $student = TuitionStudent::findOrFail($validated['student_id']);
        
        $expectedAmount = $student->payment_option === 'option1' ? 1000.00 : 1500.00;

        if ($validated['amount'] >= $expectedAmount) {
            $student->update([
                'amount_paid' => $validated['amount'],
                'payment_status' => 'paid',
                'status' => 'active',
            ]);

            return redirect()->route('tuition.success', ['reference' => $student->payment_reference])
                ->with('success', 'Payment successful! Welcome to the tuition program.');
        } else {
            $student->update([
                'amount_paid' => $validated['amount'],
                'payment_status' => 'partial',
            ]);

            return back()->with('error', 'Insufficient payment amount. Expected: GHS ' . number_format($expectedAmount, 2));
        }
    }

    /**
     * Show success page
     */
    public function success(Request $request)
    {
        $reference = $request->get('reference');
        $student = TuitionStudent::where('payment_reference', $reference)->firstOrFail();

        $schedules = TuitionSchedule::active()
            ->where('tuition_option', $student->payment_option)
            ->get();

        return view('tuition.success', compact('student', 'schedules'));
    }

    /**
     * Show terms and conditions
     */
    public function terms()
    {
        return view('tuition.terms');
    }
}
