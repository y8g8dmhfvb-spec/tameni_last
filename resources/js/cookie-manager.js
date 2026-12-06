// ========== Cookie Manager للتأمين ==========
// إدارة تفضيلات المستخدم وتتبع الزيارات

import Cookies from 'js-cookie';

/**
 * إدارة تفضيلات المستخدم
 */
export const UserPreferences = {
    /**
     * حفظ آخر نوع تأمين اختاره المستخدم
     */
    saveInsuranceType(type) {
        Cookies.set('last_insurance_type', type, { expires: 30 });
        console.log('✅ تم حفظ نوع التأمين:', type);
    },

    /**
     * استرجاع آخر نوع تأمين
     */
    getInsuranceType() {
        return Cookies.get('last_insurance_type');
    },

    /**
     * حفظ معلومات المركبة الأخيرة
     */
    saveVehicleInfo(vehicleData) {
        const data = {
            type: vehicleData.type,
            model: vehicleData.model,
            year: vehicleData.year,
            savedAt: new Date().toISOString()
        };
        Cookies.set('last_vehicle', JSON.stringify(data), { expires: 30 });
        console.log('✅ تم حفظ معلومات المركبة:', data);
    },

    /**
     * استرجاع معلومات المركبة الأخيرة
     */
    getVehicleInfo() {
        const data = Cookies.get('last_vehicle');
        return data ? JSON.parse(data) : null;
    },

    /**
     * حفظ المنطقة المفضلة
     */
    saveRegion(region) {
        Cookies.set('preferred_region', region, { expires: 365 });
        console.log('✅ تم حفظ المنطقة:', region);
    },

    /**
     * استرجاع المنطقة المفضلة
     */
    getRegion() {
        return Cookies.get('preferred_region');
    },

    /**
     * مسح جميع التفضيلات
     */
    clearAll() {
        Cookies.remove('last_insurance_type');
        Cookies.remove('last_vehicle');
        Cookies.remove('preferred_region');
        console.log('✅ تم مسح جميع التفضيلات');
    }
};

/**
 * تتبع الزيارات والسلوك
 */
export const VisitorTracking = {
    /**
     * تحقق من الزيارة الأولى
     */
    isFirstVisit() {
        return !Cookies.get('visited_before');
    },

    /**
     * تسجيل الزيارة
     */
    recordVisit() {
        const visitCount = parseInt(Cookies.get('visit_count') || '0') + 1;
        Cookies.set('visit_count', visitCount.toString(), { expires: 365 });
        Cookies.set('visited_before', 'true', { expires: 365 });
        Cookies.set('last_visit', new Date().toISOString(), { expires: 365 });
        
        console.log(`✅ تم تسجيل الزيارة رقم ${visitCount}`);
        return visitCount;
    },

    /**
     * الحصول على عدد الزيارات
     */
    getVisitCount() {
        return parseInt(Cookies.get('visit_count') || '0');
    },

    /**
     * الحصول على تاريخ آخر زيارة
     */
    getLastVisit() {
        const lastVisit = Cookies.get('last_visit');
        return lastVisit ? new Date(lastVisit) : null;
    },

    /**
     * عرض رسالة ترحيبية للزائر الجديد
     */
    showWelcomeMessage() {
        // نافذة الترحيب أُزيلت بناءً على الطلب؛ نكتفي بتسجيل الزيارة
        this.recordVisit();
    }
};

/**
 * إدارة جلسة الاقتباس (Quote Session)
 */
export const QuoteSession = {
    /**
     * حفظ بيانات الاقتباس المؤقتة
     */
    saveQuoteData(quoteData) {
        Cookies.set('quote_session', JSON.stringify(quoteData), { expires: 1 }); // يوم واحد
        console.log('✅ تم حفظ بيانات الاقتباس');
    },

    /**
     * استرجاع بيانات الاقتباس
     */
    getQuoteData() {
        const data = Cookies.get('quote_session');
        return data ? JSON.parse(data) : null;
    },

    /**
     * مسح جلسة الاقتباس
     */
    clearQuote() {
        Cookies.remove('quote_session');
        console.log('✅ تم مسح جلسة الاقتباس');
    },

    /**
     * حفظ خطوة معينة في نموذج متعدد الخطوات
     */
    saveStep(stepNumber, stepData) {
        const allSteps = this.getQuoteData() || {};
        allSteps[`step_${stepNumber}`] = stepData;
        this.saveQuoteData(allSteps);
    },

    /**
     * استرجاع خطوة معينة
     */
    getStep(stepNumber) {
        const allSteps = this.getQuoteData() || {};
        return allSteps[`step_${stepNumber}`] || null;
    }
};

/**
 * تهيئة إدارة الكوكيز عند تحميل الصفحة
 */
export function initializeCookieManager() {
    console.log('🍪 تهيئة Cookie Manager...');

    // تسجيل الزيارة وعرض رسالة الترحيب للزوار الجدد
    VisitorTracking.showWelcomeMessage();

    // استرجاع وتعبئة آخر نوع تأمين اختاره المستخدم
    const lastInsuranceType = UserPreferences.getInsuranceType();
    if (lastInsuranceType) {
        const insuranceSelect = document.querySelector('#insurance_type, select[name="insurance_type"]');
        if (insuranceSelect) {
            insuranceSelect.value = lastInsuranceType;
            console.log('✅ تم استرجاع آخر نوع تأمين:', lastInsuranceType);
        }
    }

    // استرجاع آخر منطقة
    const lastRegion = UserPreferences.getRegion();
    if (lastRegion) {
        const regionSelect = document.querySelector('#region, select[name="region"]');
        if (regionSelect) {
            regionSelect.value = lastRegion;
            console.log('✅ تم استرجاع آخر منطقة:', lastRegion);
        }
    }

    // استرجاع بيانات المركبة الأخيرة
    const lastVehicle = UserPreferences.getVehicleInfo();
    if (lastVehicle) {
        console.log('✅ تم العثور على بيانات المركبة السابقة:', lastVehicle);
        // يمكن تعبئة الحقول تلقائياً إذا أردت
    }

    // حفظ التفضيلات عند التغيير
    setupAutoSave();

    console.log('✅ Cookie Manager جاهز');
}

/**
 * إعداد الحفظ التلقائي للتفضيلات
 */
function setupAutoSave() {
    // حفظ نوع التأمين عند التغيير
    const insuranceSelect = document.querySelector('#insurance_type, select[name="insurance_type"]');
    if (insuranceSelect) {
        insuranceSelect.addEventListener('change', (e) => {
            UserPreferences.saveInsuranceType(e.target.value);
        });
    }

    // حفظ المنطقة عند التغيير
    const regionSelect = document.querySelector('#region, select[name="region"]');
    if (regionSelect) {
        regionSelect.addEventListener('change', (e) => {
            UserPreferences.saveRegion(e.target.value);
        });
    }

    console.log('✅ تم تفعيل الحفظ التلقائي للتفضيلات');
}

// إضافة الدوال إلى window لسهولة الوصول من Console أو Blade
window.UserPreferences = UserPreferences;
window.VisitorTracking = VisitorTracking;
window.QuoteSession = QuoteSession;

// تصدير كل شيء
export default {
    UserPreferences,
    VisitorTracking,
    QuoteSession,
    initializeCookieManager
};
