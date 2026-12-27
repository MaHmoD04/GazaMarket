<x-field name="name" label="الاسم الكامل" required autofocus autocomplete="name" />
<x-field name="username" label="اسم المستخدم" dir="ltr" class="text-right" required minlength="3" maxlength="30" autocomplete="username" hint="أحرف إنجليزية وأرقام، مثل ahmad_90" />
<x-field name="email" label="البريد الإلكتروني" type="email" dir="ltr" class="text-right" required autocomplete="email" hint="نرسل إليه رابط الاسترجاع إذا نسيت بياناتك" />
<x-field name="phone" label="رقم الجوال" type="tel" dir="ltr" class="text-right" required placeholder="05xxxxxxxx" autocomplete="tel" />
<x-field name="password" label="كلمة السر" type="password" required minlength="8" autocomplete="new-password" hint="8 أحرف على الأقل" />
<x-field name="password_confirmation" label="تأكيد كلمة السر" type="password" required autocomplete="new-password" />
