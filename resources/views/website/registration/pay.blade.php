<x-website-layout>

    <div class="ttm-row only-one-section ttm-bgcolor-white clearfix">
        <div class="container">
        </div>
        <div class="container card">
            <!-- row -->
            <div class="row ">
                <div class="col-lg-12">
                    <div class="coupon_toggle">
                        <div class="coupon_code">
                            Student Registrarion
                        </div>
                    </div>
                    <table class="table">
                        <tr>
                            <td><strong>Class</strong></td>
                            <td>{{$student->classname}}</td>
                        </tr>

                        <tr>
                            <td><strong>Full Name</strong></td>
                            <td>{{$student->firstname.' '.$student->lastname}}</td>
                        </tr>

                        <tr>
                            <td><strong>Father Name</strong></td>
                            <td>{{$student->fathername}}</td>
                        </tr>

                        <tr>
                            <td><strong>Mother name</strong></td>
                            <td>{{$student->mothername}}</td>
                        </tr>

                        <tr>
                            <td><strong>Phone</strong></td>
                            <td>{{$student->phone}}</td>
                        </tr>

                        <tr>
                            <td><strong>Address</strong></td>
                            <td>{{$student->address}}</td>
                        </tr>
                        <tr>
                            <td><strong>Registration Amount</strong></td>
                            <td>1 INR</td>
                        </tr>
                        <tr>
                            <td class="py-2">
                                <button id="rzp-button1" class="btn btn-primary px-5">Pay</button>
                            </td>
                            <td></td>
                        </tr>

                    </table>


                    <br><br><br>
                </div>

            </div><!-- row end -->
        </div>
    </div>


    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "{{env('RAZOR_PAY_API_KEY')}}", // Enter the Key ID generated from the Dashboard
            "amount": "{{$order->amount}}", // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
            "currency": "INR",
            "name": "{{strip_tags($site_title['body'])}}",
            "description": "Student Registration Fee.",
            "image": "{{$main_logo->getFirstMediaUrl('generalsetting')}}",
            "order_id": "{{$order->id}}", //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
            "handler": function(response) {
                window.location.href = "{{route('admission.registration.pay')}}"+"?status=true&pay_id="+response.razorpay_payment_id+"&student_id="+ "{{$student->id}}";
            },
            "prefill": {
                "name": "{{$student->firstname.' '.$student->lastname}}",
                "email": "info@hsglobalacade.y.in",
                "contact": "{{$student->phone}}"
            },
            "notes": {
                "address": "Razorpay Corporate Office"
            },
            "theme": {
                "color": "#3399cc"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.on('payment.failed', function(response) {
            window.location.href = "{{route('admission.registration.pay')}}"+"?status=false&pay_id="+response.error.metadata.payment_id+"&student_id="+ "{{$student->id}}";
        });
        document.getElementById('rzp-button1').onclick = function(e) {
            rzp1.open();
            e.preventDefault();
        }
    </script>

</x-website-layout>