/**
 * طبقة خريطة تخطيطية لمدينة حمص — بدون إنترنت
 * Homs City Schematic Background Layer (fully offline)
 *
 * تُرسم من إحداثيات GPS الحقيقية للمحطات، وتُحاكي تخطيط الأحياء والشوارع.
 */

'use strict';

function initCityBackground(map) {

    /* ===== Panes مخصصة تحت طبقات المحطات والخطوط ===== */
    const bgPane = map.createPane('cityBg');
    bgPane.style.zIndex = 150;
    bgPane.style.pointerEvents = 'none';

    const roadPane = map.createPane('cityRoads');
    roadPane.style.zIndex = 155;
    roadPane.style.pointerEvents = 'none';

    const labelPane = map.createPane('cityLabels');
    labelPane.style.zIndex = 160;
    labelPane.style.pointerEvents = 'none';

    /* ===== خلفية المدينة الكاملة ===== */
    L.rectangle([[34.693, 36.678], [34.762, 36.752]], {
        pane: 'cityBg',
        fillColor: '#EEE8DC',
        fillOpacity: 1,
        stroke: false,
        interactive: false
    }).addTo(map);

    /* ===== أحياء المدينة ===== */
    const districts = [
        // وسط المدينة (حول ساحة الساعة + المستشفى + الملعب)
        {
            name: 'وسط المدينة',
            bounds: [[34.720, 36.715], [34.742, 36.736]],
            color: '#D6E8F5',
            border: '#B8D0E8'
        },
        // الخالدية وحديقة الأمير وباب السباع
        {
            name: 'الخالدية',
            bounds: [[34.727, 36.724], [34.748, 36.743]],
            color: '#E8D8F5',
            border: '#C8B8E0'
        },
        // الزهراء وجامعة البعث
        {
            name: 'الزهراء',
            bounds: [[34.738, 36.703], [34.757, 36.723]],
            color: '#D5F0E3',
            border: '#B0D8C0'
        },
        // حي الوعر
        {
            name: 'الوعر',
            bounds: [[34.706, 36.684], [34.728, 36.708]],
            color: '#F0E0F5',
            border: '#D0B8E8'
        },
        // إنشاءات
        {
            name: 'إنشاءات',
            bounds: [[34.699, 36.720], [34.719, 36.742]],
            color: '#FBF0D8',
            border: '#E0D0B0'
        },
        // الميدان والمطار القديم
        {
            name: 'الميدان',
            bounds: [[34.696, 36.728], [34.718, 36.750]],
            color: '#F5E0DC',
            border: '#E0C0B8'
        },
        // الصناعي / الكونسروة
        {
            name: 'الصناعي',
            bounds: [[34.707, 36.695], [34.725, 36.715]],
            color: '#E0F0EE',
            border: '#B8D8D5'
        },
        // عكرمة
        {
            name: 'عكرمة',
            bounds: [[34.726, 36.727], [34.745, 36.743]],
            color: '#F5EDD8',
            border: '#E0D0A8'
        }
    ];

    districts.forEach(d => {
        L.rectangle(d.bounds, {
            pane: 'cityBg',
            fillColor: d.color,
            fillOpacity: 0.88,
            color: d.border,
            weight: 1.5,
            interactive: false
        }).addTo(map);
    });

    /* ===== مناطق خضراء (حدائق / فراغات) ===== */
    const greenAreas = [
        // حديقة الأمير (تقريبي)
        { center: [34.7420, 36.7320], radius: 120 },
        // الملعب البلدي
        { center: [34.7250, 36.7200], radius: 90 }
    ];

    greenAreas.forEach(g => {
        L.circle(g.center, {
            pane: 'cityBg',
            radius: g.radius,
            fillColor: '#C8E6C9',
            fillOpacity: 0.7,
            color: '#A5D6A7',
            weight: 1,
            interactive: false
        }).addTo(map);
    });

    /* ===== شوارع رئيسية ===== */
    // كل مسار: مصفوفة إحداثيات [lat, lng]
    const mainRoads = [
        // محور غرب-شرق الرئيسي: الوعر → الكونسروة → مركز المدينة → عكرمة
        [
            [34.7180, 36.6950],
            [34.7200, 36.7050],
            [34.7250, 36.7150],
            [34.7290, 36.7232],
            [34.7314, 36.7232],
            [34.7350, 36.7280],
            [34.7380, 36.7350]
        ],
        // محور جنوب-شمال: ميدان الحرية → ساحة الساعة → الخالدية → الزهراء → الجامعة
        [
            [34.7050, 36.7300],
            [34.7100, 36.7280],
            [34.7200, 36.7250],
            [34.7290, 36.7232],
            [34.7314, 36.7232],
            [34.7380, 36.7180],
            [34.7450, 36.7150],
            [34.7500, 36.7100]
        ],
        // شارع جنوبي: ميدان الحرية → الميدان → المطار
        [
            [34.7200, 36.7250],
            [34.7200, 36.7300],
            [34.7180, 36.7350],
            [34.7100, 36.7380],
            [34.7050, 36.7400]
        ],
        // شارع الخالدية والأمير
        [
            [34.7314, 36.7232],
            [34.7320, 36.7260],
            [34.7380, 36.7280],
            [34.7420, 36.7320]
        ]
    ];

    const secondaryRoads = [
        // الكونسروة → إنشاءات
        [[34.7150, 36.7050], [34.7130, 36.7100], [34.7100, 36.7200], [34.7100, 36.7300]],
        // الوعر → الزهراء (طريق شمالي)
        [[34.7180, 36.6950], [34.7300, 36.6980], [34.7380, 36.7000], [34.7450, 36.7050]],
        // ميدان الحرية ← → الملعب
        [[34.7200, 36.7250], [34.7250, 36.7200]],
        // باب السباع
        [[34.7314, 36.7232], [34.7320, 36.7260]]
    ];

    // ظل الشارع (أبيض عريض)
    mainRoads.forEach(coords => {
        L.polyline(coords, {
            pane: 'cityRoads',
            color: '#FFFFFF',
            weight: 10,
            opacity: 0.85,
            interactive: false,
            lineJoin: 'round',
            lineCap: 'round'
        }).addTo(map);
    });

    // حد الشارع (رمادي فاتح)
    mainRoads.forEach(coords => {
        L.polyline(coords, {
            pane: 'cityRoads',
            color: '#D8CEBC',
            weight: 8,
            opacity: 0.6,
            interactive: false,
            lineJoin: 'round',
            lineCap: 'round'
        }).addTo(map);
    });

    // شوارع ثانوية
    secondaryRoads.forEach(coords => {
        L.polyline(coords, {
            pane: 'cityRoads',
            color: '#FFFFFF',
            weight: 5,
            opacity: 0.7,
            interactive: false,
            lineJoin: 'round',
            lineCap: 'round'
        }).addTo(map);
    });

    /* ===== ساحات (تقاطعات رئيسية) ===== */
    const squares = [
        { latlng: [34.7314, 36.7232], r: 100, label: 'ساحة الساعة' },
        { latlng: [34.7200, 36.7250], r: 70,  label: 'ميدان الحرية' }
    ];

    squares.forEach(s => {
        L.circle(s.latlng, {
            pane: 'cityBg',
            radius: s.r,
            fillColor: '#F5F0E8',
            fillOpacity: 1,
            color: '#C8B89A',
            weight: 2,
            interactive: false
        }).addTo(map);
    });

    /* ===== تسميات الأحياء ===== */
    const districtLabels = [
        { pos: [34.7310, 36.7225], text: 'مركز المدينة' },
        { pos: [34.7170, 36.6970], text: 'الوعر'        },
        { pos: [34.7460, 36.7130], text: 'الزهراء'      },
        { pos: [34.7500, 36.7100], text: 'جامعة البعث'  },
        { pos: [34.7090, 36.7300], text: 'إنشاءات'      },
        { pos: [34.7360, 36.7330], text: 'عكرمة'        },
        { pos: [34.7040, 36.7390], text: 'الميدان'      },
        { pos: [34.7150, 36.7050], text: 'الصناعي'      },
        { pos: [34.7390, 36.7290], text: 'الخالدية'     }
    ];

    districtLabels.forEach(l => {
        L.marker(l.pos, {
            pane: 'cityLabels',
            icon: L.divIcon({
                className: 'city-district-label',
                html: `<span>${l.text}</span>`,
                iconSize:   [0, 0],
                iconAnchor: [0, 0]
            }),
            interactive: false,
            keyboard: false
        }).addTo(map);
    });

    /* ===== حدود المدينة ===== */
    const cityBoundary = [
        [34.758, 36.690], [34.758, 36.752],
        [34.693, 36.752], [34.693, 36.690]
    ];
    L.polygon(cityBoundary, {
        pane: 'cityBg',
        fillColor: 'transparent',
        fillOpacity: 0,
        color: '#B0A090',
        weight: 2,
        dashArray: '8 5',
        interactive: false
    }).addTo(map);

    /* ===== CSS الخاصة بالتسميات وخلفية الخريطة ===== */
    if (!document.getElementById('cityMapLayerStyle')) {
        const style = document.createElement('style');
        style.id = 'cityMapLayerStyle';
        style.textContent = `
            .leaflet-container { background: #EEE8DC !important; }

            .city-district-label {
                background: transparent !important;
                border: none !important;
                box-shadow: none !important;
            }
            .city-district-label span {
                font-family: Cairo, Arial, sans-serif;
                font-size: 10px;
                font-weight: 700;
                color: #7A6A52;
                letter-spacing: 0.03em;
                text-shadow:
                    1px  1px 2px rgba(238,232,220,0.9),
                   -1px -1px 2px rgba(238,232,220,0.9),
                    1px -1px 2px rgba(238,232,220,0.9),
                   -1px  1px 2px rgba(238,232,220,0.9);
                white-space: nowrap;
                pointer-events: none;
                user-select: none;
            }
        `;
        document.head.appendChild(style);
    }
}
