<div class="min-h-screen bg-gray-50 flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-6xl mx-auto bg-white rounded-3xl shadow-2xl shadow-[#135158]/10 flex flex-col lg:flex-row overflow-hidden border border-gray-100">

        <!-- النصف الأيمن: الصورة والديكور -->
        <div class="hidden lg:block lg:w-1/2 relative bg-cover bg-center" style="background-image: url('/booking.jpg');">
            <div class="absolute inset-0 bg-gradient-to-t from-[#135158] via-[#135158]/80 to-[#135158]/40"></div>

            <!-- معلومات تظهر على الصورة -->
            <div class="absolute bottom-10 right-10 left-10 text-white z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center">
                        <i data-lucide="sparkles" class="w-6 h-6 text-[#d4a853]"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg">عيادة ميثان</h3>
                        <p class="text-white/60 text-xs">MAYSAN CLINIC</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <i data-lucide="shield-check" class="w-5 h-5 text-[#d4a853]"></i>
                        <span>دفع آمن ومشفّر 100%</span>
                    </div>
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <i data-lucide="credit-card" class="w-5 h-5 text-[#d4a853]"></i>
                        <span>مدى • Apple Pay • Visa • Mastercard</span>
                    </div>
                    <div class="flex items-center gap-3 text-white/80 text-sm">
                        <i data-lucide="lock" class="w-5 h-5 text-[#d4a853]"></i>
                        <span>معتمدة من البنك المركزي السعودي</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- النصف الأيسر: الفورم -->
        <div class="w-full lg:w-1/2 p-8 md:p-12 relative overflow-y-auto max-h-[90vh]">

            <!-- هيدر الموبايل -->
            <div class="lg:hidden text-center mb-8">
                <h2 class="text-3xl font-bold text-[#135158]">احجز موعدك الآن</h2>
                <p class="text-gray-500 text-sm mt-2">اختاري الوقت المناسب لك ودعي العناية تبدأ</p>
            </div>



            <!-- حاوية الفورم -->
            <div id="formWrapper">
                <form id="reservationForm" action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- ===== القسم 0: اختيار العرض ===== -->
                    @isset($offers)
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#d4a853] text-white flex items-center justify-center text-xs">
                                <i data-lucide="gift" class="w-3.5 h-3.5"></i>
                            </span>
                            اختاري العرض (اختياري)
                        </h3>

                        <div>
                            <select name="offer_id" id="offerSelect" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                <option value="">بدون عرض — حجز عادي</option>
                                @foreach($offers as $offer)
                                @php
                                $discount = 0;
                                if($offer->old_price > 0) {
                                $discount = round((($offer->old_price - $offer->price) / $offer->old_price) * 100);
                                }
                                $isActive = now()->gte($offer->start_date) && now()->lte($offer->end_date);
                                @endphp
                                <option value="{{ $offer->id }}"
                                    data-price="{{ $offer->price }}"
                                    data-old-price="{{ $offer->old_price }}"
                                    data-discount="{{ $discount }}"
                                    data-title="{{ $offer->title }}"
                                    data-active="{{ $isActive ? '1' : '0' }}"
                                    data-img="{{ asset('storage/' . $offer->img) }}"
                                    {{ old('offer_id') == $offer->id ? 'selected' : '' }}>
                                    {{ $offer->title }} — {{ $offer->price }} ر.س @if($discount > 0) (خصم {{ $discount }}%) @endif
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- بطاقة تفاصيل العرض (تظهر عند اختيار عرض) -->
                        <div id="offerDetailsCard" class="hidden bg-gradient-to-br from-[#135158]/5 to-[#d4a853]/5 rounded-2xl border border-[#135158]/10 overflow-hidden transition-all duration-500">
                            <div class="flex items-start gap-4 p-4">
                                <!-- صورة العرض -->
                                <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0">
                                    <img id="offerImg" src="" alt="" class="w-full h-full object-cover">
                                </div>
                                <!-- تفاصيل العرض -->
                                <div class="flex-1 min-w-0">
                                    <h4 id="offerTitle" class="font-bold text-[#135158] text-sm mb-1 line-clamp-1"></h4>
                                    <div class="flex items-center gap-2 mb-2">
                                        <span id="offerPrice" class="text-xl font-black text-[#135158]"></span>
                                        <span id="offerOldPrice" class="text-sm text-gray-400 line-through"></span>
                                        <span id="offerDiscountBadge" class="bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"></span>
                                    </div>
                                    <div id="offerActiveBadge" class="hidden inline-flex items-center gap-1 bg-[#d4a853]/10 text-[#d4a853] text-xs font-bold px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 bg-[#d4a853] rounded-full animate-pulse"></span>
                                        عرض ساري
                                    </div>
                                </div>
                            </div>

                            <!-- خيارات الدفع -->
                            <div class="border-t border-[#135158]/10 p-4">
                                <p class="text-xs text-gray-500 mb-3 font-medium">اختاري طريقة الحجز:</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <!-- حجز بدون دفع -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="payment_method_type" value="later" class="peer absolute opacity-0" checked>
                                        <div class="border-2 border-gray-200 peer-checked:border-[#135158] peer-checked:bg-[#135158]/5 rounded-xl p-3 transition-all duration-300 text-center">
                                            <i data-lucide="calendar" class="w-5 h-5 mx-auto mb-1.5 text-gray-400 peer-checked:text-[#135158]"></i>
                                            <span class="text-xs font-bold text-gray-700 block">حجز بدون دفع</span>
                                            <span class="text-[10px] text-gray-400">ندفع في العيادة</span>
                                        </div>
                                    </label>
                                    <!-- دفع إلكتروني -->
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="payment_method_type" value="online" id="onlinePaymentRadio" class="peer absolute opacity-0">
                                        <div class="border-2 border-gray-200 peer-checked:border-[#d4a853] peer-checked:bg-[#d4a853]/5 rounded-xl p-3 transition-all duration-300 text-center">
                                            <i data-lucide="credit-card" class="w-5 h-5 mx-auto mb-1.5 text-gray-400"></i>
                                            <span class="text-xs font-bold text-gray-700 block">دفع إلكتروني</span>
                                            <span class="text-[10px] text-gray-400">آمن ومشفّر</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <!-- لو مفيش عروض -->
                    <input type="hidden" name="payment_method_type" value="later">
                    @endisset

                    <!-- ===== القسم 1: تفاصيل الموعد ===== -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#135158] text-white flex items-center justify-center text-xs">1</span>
                            تفاصيل الموعد
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">المدينة</label>
                                <select name="location_id" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                    <option value="">اختاري المدينة</option>
                                    @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الفرع</label>
                                <select required name="branch_id" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                    <option value="">اختاري الفرع</option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">القسم</label>
                                <select name="department_id" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                    <option value="">اختاري القسم</option>
                                    @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الخدمة</label>
                                <select name="service_id" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                    <option value="">اختاري الخدمة</option>
                                    @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">الطبيب (اختياري)</label>
                                <select name="doctor_id" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                                    <option value="">اختاري الطبيب</option>
                                    @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">التاريخ المفضل</label>
                                <input required type="date" name="reservation_date" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">الوقت المفضل</label>
                                <input required type="time" name="reservation_time" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- ===== القسم 2: البيانات الشخصية ===== -->
                    <div class="space-y-4 pt-4 border-t border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-[#135158] text-white flex items-center justify-center text-xs">2</span>
                            بياناتك الشخصية
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">الاسم بالكامل</label>
                                <input required type="text" name="name" placeholder="مثال: فاطمة أحمد" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">رقم الجوال</label>
                                <input required type="tel" name="phone" placeholder="05xxxxxxxx" dir="ltr" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm text-left">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">البريد الإلكتروني (اختياري)</label>
                                <input type="email" name="email" placeholder="email@example.com" dir="ltr" class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm text-left">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">رسالتك (اختياري)</label>
                                <textarea name="message" rows="3" placeholder="اكتب رسالتك أو استفسارك هنا..." class="w-full bg-gray-50 border border-gray-200 text-gray-900 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#135158] transition text-sm resize-none"></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- خيارات الدفع -->
                    <div class="border-t border-[#135158]/10 p-4">
                        <p class="text-xs text-gray-500 mb-3 font-medium">اختاري طريقة الحجز:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- ✅ غيّر value من "later" إلى "cash" -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method_type" value="cash" class="peer absolute opacity-0" checked>
                                <div class="border-2 border-gray-200 peer-checked:border-[#135158] peer-checked:bg-[#135158]/5 rounded-xl p-3 transition-all duration-300 text-center">
                                    <i data-lucide="calendar" class="w-5 h-5 mx-auto mb-1.5 text-gray-400 peer-checked:text-[#135158]"></i>
                                    <span class="text-xs font-bold text-gray-700 block">حجز بدون دفع</span>
                                    <span class="text-[10px] text-gray-400">ندفع في العيادة</span>
                                </div>
                            </label>
                            <!-- الدفع الإلكتروني -->
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method_type" value="online" id="onlinePaymentRadio" class="peer absolute opacity-0">
                                <div class="border-2 border-gray-200 peer-checked:border-[#d4a853] peer-checked:bg-[#d4a853]/5 rounded-xl p-3 transition-all duration-300 text-center">
                                    <i data-lucide="credit-card" class="w-5 h-5 mx-auto mb-1.5 text-gray-400"></i>
                                    <span class="text-xs font-bold text-gray-700 block">دفع إلكتروني</span>
                                    <span class="text-[10px] text-gray-400">آمن ومشفّر</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div id="formErrorMessage" class="hidden mb-6 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm">
                        <ul id="errorList" class="list-disc list-inside"></ul>
                    </div>
                    <!-- ===== أزرار الإرسال ===== -->
                    <div class="pt-2 space-y-3">
                        <!-- زر الحجز العادي -->
                        <button type="submit" id="submitBtn" class="w-full bg-[#135158] text-white font-bold py-3.5 rounded-xl hover:bg-[#1a6b73] transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-[#135158]/30 text-lg flex items-center justify-center gap-2">
                            <span id="submitText">تأكيد الحجز</span>
                            <svg id="submitSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>

                        <!-- زر الدفع الإلكتروني (يظهر عند اختيار عرض + دفع إلكتروني) -->
                        <button type="button" id="onlinePayBtn" class="hidden w-full bg-gradient-to-r from-[#d4a853] to-[#c9952e] text-white font-bold py-3.5 rounded-xl hover:from-[#c9952e] hover:to-[#b8841f] transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-[#d4a853]/30 text-lg flex items-center justify-center gap-2">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                            <span>ادفعي إلكترونياً — <span id="payAmount"></span> ر.س</span>
                        </button>

                        <!-- تأمين الدفع -->
                        <div id="securePayNote" class="hidden flex items-center justify-center gap-2 text-xs text-gray-400">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                            <span>دفع آمن عبر Tap • مدى • Apple Pay • Visa</span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- حاوية رسالة النجاح -->
            <div id="successWrapper" class="hidden flex flex-col items-center justify-center h-full text-center py-10">
                <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-green-100">
                    <i class="fas fa-check-circle text-green-500 text-4xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">تم الحجز بنجاح!</h3>
                <p class="text-gray-500 mb-8">هل تريد حجز موعد آخر؟</p>

                <div id="successActions" class="flex flex-col sm:flex-row justify-center gap-3 w-full max-w-sm">
                    <button id="btnAnotherBooking" class="bg-[#135158] text-white font-bold py-3 px-6 rounded-xl hover:bg-[#1a6b73] transition-all duration-300 shadow-lg shadow-[#135158]/20 flex items-center justify-center gap-2">
                        <i class="fas fa-plus"></i> نعم، حجز آخر
                    </button>
                    <button id="btnNoThanks" class="bg-gray-100 text-gray-700 font-bold py-3 px-6 rounded-xl hover:bg-gray-200 transition-all duration-300 border border-gray-200">
                        لا، شكراً
                    </button>
                </div>

                <div id="thankYouMsg" class="hidden mt-8 text-[#135158] font-semibold text-lg">
                    <p>شكراً لتواصلك معنا! سنتواصل معك قريباً لتأكيد الموعد.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- كود الجافاسكريبت -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('reservationForm');
        const formWrapper = document.getElementById('formWrapper');
        const successWrapper = document.getElementById('successWrapper');
        const errorBox = document.getElementById('formErrorMessage');
        const errorList = document.getElementById('errorList');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitSpinner = document.getElementById('submitSpinner');

        const btnAnotherBooking = document.getElementById('btnAnotherBooking');
        const btnNoThanks = document.getElementById('btnNoThanks');
        const successActions = document.getElementById('successActions');
        const thankYouMsg = document.getElementById('thankYouMsg');

        // ===== عناصر العرض والدفع =====
        const offerSelect = document.getElementById('offerSelect');
        const offerDetailsCard = document.getElementById('offerDetailsCard');
        const offerImg = document.getElementById('offerImg');
        const offerTitle = document.getElementById('offerTitle');
        const offerPrice = document.getElementById('offerPrice');
        const offerOldPrice = document.getElementById('offerOldPrice');
        const offerDiscountBadge = document.getElementById('offerDiscountBadge');
        const offerActiveBadge = document.getElementById('offerActiveBadge');
        const onlinePayBtn = document.getElementById('onlinePayBtn');
        const payAmount = document.getElementById('payAmount');
        const securePayNote = document.getElementById('securePayNote');
        const onlinePaymentRadio = document.getElementById('onlinePaymentRadio');

        let selectedOfferData = null;

        // ===== تغيير العرض =====
        if (offerSelect) {
            offerSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];

                if (this.value && selected.dataset.price) {
                    // عرض مختار
                    selectedOfferData = {
                        id: this.value,
                        price: selected.dataset.price,
                        oldPrice: selected.dataset.oldPrice,
                        discount: selected.dataset.discount,
                        title: selected.dataset.title,
                        active: selected.dataset.active,
                        img: selected.dataset.img,
                    };

                    // تعبئة البطاقة
                    offerImg.src = selectedOfferData.img;
                    offerTitle.textContent = selectedOfferData.title;
                    offerPrice.textContent = selectedOfferData.price + ' ر.س';

                    if (selectedOfferData.oldPrice && selectedOfferData.oldPrice > 0) {
                        offerOldPrice.textContent = selectedOfferData.oldPrice + ' ر.س';
                        offerOldPrice.classList.remove('hidden');
                    } else {
                        offerOldPrice.classList.add('hidden');
                    }

                    if (selectedOfferData.discount > 0) {
                        offerDiscountBadge.textContent = 'خصم ' + selectedOfferData.discount + '%';
                        offerDiscountBadge.classList.remove('hidden');
                    } else {
                        offerDiscountBadge.classList.add('hidden');
                    }

                    if (selectedOfferData.active === '1') {
                        offerActiveBadge.classList.remove('hidden');
                    } else {
                        offerActiveBadge.classList.add('hidden');
                    }

                    // إظهار البطاقة
                    offerDetailsCard.classList.remove('hidden');
                    payAmount.textContent = selectedOfferData.price;

                    // تحديث زر الحجز
                    updateSubmitButton();

                } else {
                    // بدون عرض
                    selectedOfferData = null;
                    offerDetailsCard.classList.add('hidden');
                    onlinePayBtn.classList.add('hidden');
                    securePayNote.classList.add('hidden');
                    submitBtn.classList.remove('hidden');
                    submitText.textContent = 'تأكيد الحجز';
                }
            });
        }

        // ===== تغيير طريقة الدفع =====
        document.querySelectorAll('input[name="payment_method_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                updateSubmitButton();
            });
        });

        function updateSubmitButton() {
            const isOnline = document.querySelector('input[name="payment_method_type"]:checked')?.value === 'online';

            if (selectedOfferData && isOnline) {
                // دفع إلكتروني
                submitBtn.classList.add('hidden');
                onlinePayBtn.classList.remove('hidden');
                securePayNote.classList.remove('hidden');
                payAmount.textContent = selectedOfferData.price;
            } else if (selectedOfferData) {
                // حجز عرض بدون دفع (كاش)
                submitBtn.classList.remove('hidden');
                onlinePayBtn.classList.add('hidden');
                securePayNote.classList.add('hidden');
                submitText.textContent = 'تأكيد حجز العرض';
            } else {
                // حجز عادي (كاش)
                submitBtn.classList.remove('hidden');
                onlinePayBtn.classList.add('hidden');
                securePayNote.classList.add('hidden');
                submitText.textContent = 'تأكيد الحجز';
            }
        }

        // ===== الدفع الإلكتروني =====
        if (onlinePayBtn) {
            onlinePayBtn.addEventListener('click', function() {
                if (!selectedOfferData) {
                    alert('يرجى اختيار عرض أولاً');
                    return;
                }

                // التحقق من الحقول المطلوبة
                const name = form.querySelector('[name="name"]').value.trim();
                const phone = form.querySelector('[name="phone"]').value.trim();
                const email = form.querySelector('[name="email"]').value.trim();
                const branchId = form.querySelector('[name="branch_id"]').value;

                if (!name || !phone || !branchId) {
                    errorList.innerHTML = '<li>يرجى ملء الاسم ورقم الجوال والفرع قبل الدفع</li>';
                    errorBox.classList.remove('hidden');
                    return;
                }

                if (!email) {
                    errorList.innerHTML = '<li>البريد الإلكتروني مطلوب للدفع الإلكتروني</li>';
                    errorBox.classList.remove('hidden');
                    return;
                }

                // إظهار حالة التحميل
                onlinePayBtn.disabled = true;
                onlinePayBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                جاري التحويل لبوابة الدفع...
            `;

                // إرسال طلب الدفع
                fetch('{{ route("payment.process") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            offer_id: selectedOfferData.id,
                            amount: selectedOfferData.price,
                            description: selectedOfferData.title,
                            customer_name: name,
                            customer_email: email,
                            customer_phone: phone,
                            branch_id: branchId,
                            reservation_date: form.querySelector('[name="reservation_date"]').value,
                            reservation_time: form.querySelector('[name="reservation_time"]').value,
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.url) {
                            // تحويل المستخدم لصفحة الدفع
                            window.location.href = data.url;
                        } else {
                            throw new Error(data.message || 'حدث خطأ أثناء إنشاء عملية الدفع');
                        }
                    })
                    .catch(error => {
                        onlinePayBtn.disabled = false;
                        onlinePayBtn.innerHTML = `<i data-lucide="lock" class="w-5 h-5"></i><span>ادفعي إلكترونياً — <span id="payAmount">${selectedOfferData.price}</span> ر.س</span>`;
                        lucide.createIcons();

                        errorList.innerHTML = `<li>${error.message || 'حدث خطأ أثناء الاتصال ببوابة الدفع'}</li>`;
                        errorBox.classList.remove('hidden');
                    });
            });
        }

        // ===== إرسال الفورم العادي =====
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // لو الدفع إلكتروني، لا ترسل الفورم العادي
            if (selectedOfferData && document.querySelector('input[name="payment_method_type"]:checked')?.value === 'online') {
                onlinePayBtn.click();
                return;
            }

            errorBox.classList.add('hidden');
            errorList.innerHTML = '';

            submitBtn.disabled = true;
            submitText.textContent = 'جاري الإرسال...';
            submitSpinner.classList.remove('hidden');

            const formData = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (response.ok) return response.json();
                    return response.json().then(err => {
                        throw err;
                    });
                })
                .then(data => {
                    formWrapper.classList.add('hidden');
                    successWrapper.classList.remove('hidden');

                    submitBtn.disabled = false;
                    submitText.textContent = 'تأكيد الحجز';
                    submitSpinner.classList.add('hidden');
                    form.reset();

                    // إخفاء بطاقة العرض
                    if (offerDetailsCard) offerDetailsCard.classList.add('hidden');
                    if (onlinePayBtn) onlinePayBtn.classList.add('hidden');
                    if (securePayNote) securePayNote.classList.add('hidden');
                    selectedOfferData = null;

                    successActions.classList.remove('hidden');
                    thankYouMsg.classList.add('hidden');
                })
                .catch(error => {
                    submitBtn.disabled = false;
                    submitText.textContent = 'تأكيد الحجز';
                    submitSpinner.classList.add('hidden');

                    if (error.errors) {
                        let errorsHtml = '';
                        for (let key in error.errors) {
                            error.errors[key].forEach(msg => {
                                errorsHtml += `<li>${msg}</li>`;
                            });
                        }
                        errorList.innerHTML = errorsHtml;
                        errorBox.classList.remove('hidden');
                    } else {
                        errorList.innerHTML = '<li>حدث خطأ غير متوقع، يرجى المحاولة لاحقاً.</li>';
                        errorBox.classList.remove('hidden');
                    }
                });
        });

        btnAnotherBooking.addEventListener('click', function() {
            successWrapper.classList.add('hidden');
            formWrapper.classList.remove('hidden');
        });

        btnNoThanks.addEventListener('click', function() {
            successActions.classList.add('hidden');
            thankYouMsg.classList.remove('hidden');
        });
    });
</script>

@include('includes.payment-way')
