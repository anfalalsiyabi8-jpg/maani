System Scenario

SilverCare is an elderly care support system with five main actors:

User (elderly person/patient)
Doctor
Admin
Pharmacy
Emergency service
The system helps the user manage daily healthcare through:

registration and login
medication schedules
doctor appointments
prescriptions
messaging
emergency alerts
admin monitoring and reporting
Main Workflow

User registration and login
A new user creates an account.
The system stores the user in Users.
The user logs in and opens the dashboard.
Profile management
The user updates phone, address, or email.
The system saves changes in Users.
Medication workflow
The user adds medication name, dosage, time, and notes.
The system stores this in Medications.
The user can review and manage reminder records.
Appointment workflow
The user requests an appointment with a doctor.
The system stores it in Appointments with a status like pending.
The doctor/admin can later confirm, complete, or update it.
Prescription workflow
A prescription is linked between user, doctor, and pharmacy.
The system stores it in Prescriptions.
Pharmacy details are connected through Pharmacies.
Messaging workflow
Users send messages to other users in the current schema.
The system stores sender, receiver, text, and time in Messages.
This supports care coordination and communication.
Emergency workflow
A user creates an SOS/emergency alert with location and status.
The system stores it in Emergencies.
Admin or staff can monitor and update the emergency status.
Admin workflow
Admin logs in through the admin side.
Admin manages all major entities:
users, doctors, admins, pharmacies, medications, appointments, prescriptions, messages, emergencies, and reports.
Admin creates reports stored in Reports.
End-to-End Example Scenario

A typical scenario is:

Fatima registers in SilverCare.
She logs in and updates her profile.
She adds her daily medicines.
She books an appointment with Dr. Sarah Ahmed.
After consultation, a prescription is created and linked to a pharmacy.
She sends messages for follow-up.
If she faces an urgent problem, she creates an emergency alert with her location.
The admin monitors system activity and generates reports.
Workflow Summary by Actor

User: register, login, manage profile, manage medications, request appointments, view prescriptions, send messages, trigger emergency alerts
Doctor: review appointments, provide prescriptions, support treatment workflow
Pharmacy: receive prescription-related records
Emergency: respond to user SOS alerts
Admin: manage all records and generate reports
If you want, I can turn this into:

a formal report section
a use case narrative
or a workflow diagram in text/mermaid.

سيناريو النظام

سيلفر كير هو نظام دعم لرعاية كبار السن، ويتكون من خمسة عناصر رئيسية:

المستخدم (كبير السن/المريض)
الطبيب
الإدارة
الصيدلية
خدمة الطوارئ
يساعد النظام المستخدم على إدارة رعايته الصحية اليومية من خلال:

التسجيل وتسجيل الدخول
جداول الأدوية
مواعيد الطبيب
الوصفات الطبية
المراسلة
تنبيهات الطوارئ
مراقبة الإدارة وإعداد التقارير
سير العمل الرئيسي

تسجيل المستخدم وتسجيل الدخول
ينشئ مستخدم جديد حسابًا.
يخزن النظام بيانات المستخدم في "المستخدمون".
يسجل المستخدم دخوله ويفتح لوحة التحكم.
إدارة الملف الشخصي
يُحدّث المستخدم رقم الهاتف أو العنوان أو البريد الإلكتروني.
يحفظ النظام التغييرات في "المستخدمون".
سير عمل الأدوية
يضيف المستخدم اسم الدواء والجرعة والوقت والملاحظات.
يخزن النظام هذه البيانات في "الأدوية".
يمكن للمستخدم مراجعة سجلات التذكير وإدارتها.
سير عمل المواعيد
يطلب المستخدم موعدًا مع الطبيب.
يخزن النظام الموعد في "المواعيد" بحالة "معلق".

يمكن للطبيب/المسؤول لاحقًا تأكيد الوصفة الطبية أو إكمالها أو تحديثها.

سير عمل الوصفات الطبية
يتم ربط الوصفة الطبية بين المستخدم والطبيب والصيدلية.

يخزن النظام الوصفات الطبية في قسم الوصفات الطبية.

ترتبط تفاصيل الصيدلية من خلال قسم الصيدليات.

سير عمل المراسلة
يرسل المستخدمون رسائل إلى مستخدمين آخرين ضمن المخطط الحالي.

يخزن النظام اسم المرسل والمستلم والنص والوقت في قسم الرسائل.

يدعم هذا تنسيق الرعاية والتواصل.

سير عمل الطوارئ
ينشئ المستخدم تنبيهًا طارئًا مع تحديد الموقع والحالة.

يخزن النظام هذا التنبيه في قسم الطوارئ.

يمكن للمسؤول أو الموظفين مراقبة حالة الطوارئ وتحديثها.

سير عمل المسؤول
يسجل المسؤول دخوله من خلال لوحة التحكم الخاصة به.

يدير المسؤول جميع الكيانات الرئيسية:
المستخدمون، الأطباء، المسؤولون، الصيدليات، الأدوية، المواعيد، الوصفات الطبية، الرسائل، حالات الطوارئ، والتقارير.
ينشئ المسؤول التقارير ويخزنها في قسم التقارير.

مثال توضيحي شامل

مثال نموذجي:

تسجل فاطمة في نظام SilverCare.

تسجل دخولها وتُحدّث ملفها الشخصي.

تضيف أدويتها اليومية.

تحجز موعدًا مع الدكتورة سارة أحمد.

بعد الاستشارة، تُصدر وصفة طبية وتُربط بالصيدلية.
تُرسل رسائل للمتابعة.
في حال واجهت مشكلة طارئة، تُنشئ تنبيهًا طارئًا مع تحديد موقعها.
يُراقب المسؤول نشاط النظام ويُنشئ التقارير.

ملخص سير العمل حسب المستخدم:

المستخدم: التسجيل، تسجيل الدخول، إدارة الملف الشخصي، إدارة الأدوية، طلب المواعيد، عرض الوصفات الطبية، إرسال الرسائل، تفعيل التنبيهات الطارئة.
الطبيب: مراجعة المواعيد، إصدار الوصفات الطبية، دعم سير العلاج.
الصيدلية: استلام السجلات المتعلقة بالوصفات الطبية.
الطوارئ: الاستجابة لتنبيهات الطوارئ من المستخدم.
المسؤول: إدارة جميع السجلات وإنشاء التقارير.