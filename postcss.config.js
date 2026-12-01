export default {
    plugins: {
        tailwindcss: {},           // ✅ معالج Tailwind CSS
        autoprefixer: {},          // ✅ إضافة prefixes تلقائياً للمتصفحات
        // ✅ تقليل حجم CSS وإزالة الكود غير المستخدم (Production only)
        ...(process.env.NODE_ENV === 'production' ? {
            cssnano: {
                preset: ['default', {
                    calc: false,
                    discardComments: { removeAll: true },
                    normalizeWhitespace: true,
                    minifySelectors: true,
                    minifyParams: true,
                }]
            }
        } : {})
    },
};
