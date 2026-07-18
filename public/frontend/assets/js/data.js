/* ═══════════════════════════════════════════════
   PORTAL DATA — Mock Healthcare Data
   ═══════════════════════════════════════════════ */

const SPECIALTIES = [
  { id: 1, name: 'Cardiology', icon: 'bi-heart-pulse-fill', color: '#EF4444', bg: '#FEE2E2', desc: 'Heart & cardiovascular system' },
  { id: 2, name: 'Neurology', icon: 'bi-cpu', color: '#3B82F6', bg: '#DBEAFE', desc: 'Brain & nervous system' },
  { id: 3, name: 'Orthopedics', icon: 'bi-person-wheelchair', color: '#8B5CF6', bg: '#EDE9FE', desc: 'Bones, joints & muscles' },
  { id: 4, name: 'Dermatology', icon: 'bi-hand-index-thumb', color: '#F97316', bg: '#FED7AA', desc: 'Skin, hair & nails' },
  { id: 5, name: 'Pediatrics', icon: 'bi-emoji-smile', color: '#EC4899', bg: '#FCE7F3', desc: 'Child health & development' },
  { id: 6, name: 'ENT', icon: 'bi-ear', color: '#14B8A6', bg: '#CCFBF1', desc: 'Ear, nose & throat' },
  { id: 7, name: 'Gynecology', icon: 'bi-gender-female', color: '#E91E63', bg: '#FCE4EC', desc: 'Women\'s health' },
  { id: 8, name: 'Oncology', icon: 'bi-capsule', color: '#7C3AED', bg: '#EDE9FE', desc: 'Cancer treatment & care' },
  { id: 9, name: 'Dentistry', icon: 'bi-heart', color: '#0EA5E9', bg: '#E0F2FE', desc: 'Oral & dental health' },
  { id: 10, name: 'Ophthalmology', icon: 'bi-eye', color: '#10B981', bg: '#D1FAE5', desc: 'Eye care & surgery' },
  { id: 11, name: 'Psychiatry', icon: 'bi-brain', color: '#F59E0B', bg: '#FEF3C7', desc: 'Mental health & wellness' },
  { id: 12, name: 'Urology', icon: 'bi-shield-plus', color: '#6366F1', bg: '#E0E7FF', desc: 'Urinary tract & kidneys' },
  { id: 13, name: 'Gastroenterology', icon: 'bi-lungs', color: '#22C55E', bg: '#DCFCE7', desc: 'Digestive system' },
  { id: 14, name: 'Pulmonology', icon: 'bi-wind', color: '#06B6D4', bg: '#CFFAFE', desc: 'Respiratory system' }
];

const DOCTORS = [
  { id: 1, name: 'Dr. Neerav Goyal', specialty: 'Hepatology', specialtyId: 13, qual: 'MBBS, MD, DM', exp: '18 Years', hospital: 'Apollo Hospital Delhi', edu: 'AIIMS Delhi', rating: 4.8, reviews: 124, fee: 1200, img: '../img/Dr. Neerav Goya.webp', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#0d9488' },
  { id: 2, name: 'Dr. Rukaya Mir', specialty: 'Surgical Oncology', specialtyId: 8, qual: 'MBBS, MS, MCh', exp: '14 Years', hospital: 'Apollo Hospital Delhi', edu: 'PGIMER Chandigarh', rating: 4.7, reviews: 98, fee: 1500, img: '../img/rukayya-mir.jpg', lang: ['English', 'Hindi', 'Kashmiri'], available: true, gender: 'female', city: 'Delhi', deptTagColor: '#dc2626' },
  { id: 3, name: 'Dr. Pranav Kumar', specialty: 'Neurology', specialtyId: 2, qual: 'MBBS, MD, DM', exp: '20 Years', hospital: 'Apollo Hospital Delhi', edu: 'NIMHANS Bangalore', rating: 4.9, reviews: 215, fee: 1800, img: '../img/Dr.-Pranav-Kumar.webp', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#003087' },
  { id: 4, name: 'Dr. Yatinder Kharbanda', specialty: 'Orthopedics', specialtyId: 3, qual: 'MBBS, MS, DNB', exp: '22 Years', hospital: 'Apollo Hospital Delhi', edu: 'Maulana Azad Medical College', rating: 4.8, reviews: 178, fee: 1500, img: '../img/Yatinder-Kharbanda.jpg', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#ea580c' },
  { id: 5, name: 'Dr. Sandeep Guleria', specialty: 'Urology', specialtyId: 12, qual: 'MBBS, MS, MCh', exp: '16 Years', hospital: 'Apollo Hospital Delhi', edu: 'PGIMER Chandigarh', rating: 4.6, reviews: 87, fee: 1300, img: '../img/Dr.-Sandeep-Guleria.webp', lang: ['English', 'Hindi'], available: false, gender: 'male', city: 'Delhi', deptTagColor: '#7c3aed' },
  { id: 6, name: 'Dr. Gaurav Kharya', specialty: 'Pediatric Hematology', specialtyId: 5, qual: 'MBBS, MD, DM', exp: '15 Years', hospital: 'Apollo Hospital Delhi', edu: 'AIIMS Delhi', rating: 4.9, reviews: 156, fee: 2000, img: '../img/Gaurav-Kharya.jpg', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#6d28d9' },
  { id: 7, name: 'Dr. Deepak Govil', specialty: 'Gastroenterology', specialtyId: 13, qual: 'MBBS, MD, DM', exp: '19 Years', hospital: 'Apollo Hospital Delhi', edu: 'AIIMS Delhi', rating: 4.7, reviews: 134, fee: 1400, img: '../img/Deepak-Govil.jpg', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#059669' },
  { id: 8, name: 'Dr. Anoop K. Ganjoo', specialty: 'Cardiology', specialtyId: 1, qual: 'MBBS, MD, DM', exp: '24 Years', hospital: 'Apollo Hospital Delhi', edu: 'AIIMS Delhi', rating: 4.9, reviews: 245, fee: 2000, img: '../img/dr-anoop-k-ganjoo.jpg', lang: ['English', 'Hindi'], available: true, gender: 'male', city: 'Delhi', deptTagColor: '#b91c1c' }
];

const HOSPITALS = [
  { id: 1, name: 'Apollo Hospital Delhi', city: 'New Delhi', rating: 4.8, depts: 14, doctors: 120, emergency: true, img: '../img/apollo-hospital-delhi.webp', logo: '../img/apollo-hospitals-logo.png', beds: 710, established: 1983, desc: 'Apollo Hospital Delhi is the flagship hospital of the Apollo Hospitals Group, established in 1983. It is a JCI, NABH, and NABL accredited multi-specialty tertiary care hospital with 710 beds, offering comprehensive healthcare services across all major medical specialties.' },
  { id: 2, name: 'Apollo Hospital Mumbai', city: 'Mumbai', rating: 4.7, depts: 12, doctors: 95, emergency: true, img: '../img/apollo-hospital-mumbai.webp', logo: '../img/apollo-hospitals-logo.png', beds: 500, established: 1995, desc: 'Apollo Hospital Mumbai is a premier multi-specialty hospital in Western India, offering advanced medical care across all major specialties with state-of-the-art infrastructure and internationally trained medical professionals.' },
  { id: 3, name: 'Apollo Hospital Bangalore', city: 'Bengaluru', rating: 4.8, depts: 13, doctors: 110, emergency: true, img: '../img/apollo-hospital-bangalore.webp', logo: '../img/apollo-hospitals-logo.png', beds: 600, established: 1998, desc: 'Apollo Hospital Bangalore is a leading healthcare destination in South India, renowned for its centers of excellence in cardiac sciences, neurosciences, oncology, and organ transplantation.' },
  { id: 4, name: 'Apollo Hospital Hyderabad', city: 'Hyderabad', rating: 4.6, depts: 11, doctors: 85, emergency: true, img: '../img/apollo-hospital-hyderabad.webp', logo: '../img/apollo-hospitals-logo.png', beds: 450, established: 2001, desc: 'Apollo Hospital Hyderabad is a world-class healthcare facility known for its advanced medical technology, experienced specialists, and patient-centric approach to healthcare delivery.' },
  { id: 5, name: 'Apollo Hospital Noida', city: 'Noida', rating: 4.5, depts: 10, doctors: 75, emergency: false, img: '../img/apollo-noida.jpg', logo: '../img/apollo-hospitals-logo.png', beds: 350, established: 2005, desc: 'Apollo Hospital Noida serves the National Capital Region with comprehensive medical services across major specialties, focusing on quality care and patient satisfaction.' }
];

const TESTIMONIALS = [
  { name: 'Sarah Johnson', detail: 'Patient from USA', quote: 'The care I received at Apollo was outstanding. The doctors were incredibly knowledgeable and the support staff made me feel at home.', rating: 5, img: 'https://i.pravatar.cc/100?img=47' },
  { name: 'Ahmed Al-Rashid', detail: 'Patient from Dubai', quote: 'From visa assistance to post-surgery follow-up, everything was handled professionally. Truly world-class healthcare.', rating: 5, img: 'https://i.pravatar.cc/100?img=68' },
  { name: 'Maria Petrova', detail: 'Patient from Russia', quote: 'I came for a complex spine surgery and the results exceeded my expectations. The facilities are top-notch.', rating: 4, img: 'https://i.pravatar.cc/100?img=44' },
  { name: 'John Kamau', detail: 'Patient from Kenya', quote: 'The international patient team made my journey so easy. Highly recommend Apollo for anyone seeking medical treatment in India.', rating: 5, img: 'https://i.pravatar.cc/100?img=12' },
  { name: 'Chen Wei', detail: 'Patient from China', quote: 'The robotic surgery was a miracle. I was back on my feet in no time. Thank you to the entire team at Apollo.', rating: 5, img: 'https://i.pravatar.cc/100?img=32' }
];

const BLOG_POSTS = [
  { 
    slug: 'understanding-robotic-surgery', 
    title: 'Understanding Robotic Surgery: A Complete Guide', 
    category: 'Technology', 
    author: 'Dr. Neerav Goyal', 
    authorImg: '../img/Dr. Neerav Goya.webp',
    date: 'June 15, 2026', 
    readTime: '8 min read',
    excerpt: 'Robotic surgery is transforming healthcare with minimally invasive procedures that offer faster recovery and better outcomes for patients.',
    content: `
      <p class="lead">Robotic surgery represents one of the most significant advances in surgical technique in recent decades. By combining the precision of computer-assisted technology with the expertise of skilled surgeons, robotic systems enable procedures that were once considered impossible.</p>
      
      <h3>How Robotic Surgery Works</h3>
      <p>The da Vinci Surgical System, the most widely used robotic platform, consists of three main components: the surgeon console, the patient-side cart with robotic arms, and the vision system. The surgeon sits at the console and controls the instruments with hand and foot controls, while the system translates these movements into precise micro-movements inside the patient's body.</p>
      
      <h3>Key Advantages</h3>
      <ul>
        <li><strong>Enhanced Precision:</strong> Robotic instruments can rotate 540 degrees and filter out hand tremors, allowing for micro-suturing and dissection in confined spaces.</li>
        <li><strong>3D High-Definition Vision:</strong> The system provides a magnified, 3D view of the surgical field with depth perception, superior to traditional laparoscopic 2D views.</li>
        <li><strong>Minimally Invasive:</strong> Procedures are performed through small incisions (typically 8-12mm), resulting in less pain, reduced blood loss, and minimal scarring.</li>
        <li><strong>Faster Recovery:</strong> Patients typically experience shorter hospital stays, quicker return to normal activities, and reduced need for pain medication.</li>
      </ul>
      
      <h3>Common Applications</h3>
      <p>Robotic surgery is now standard for many procedures including prostatectomy, hysterectomy, colorectal surgery, cardiac valve repair, and thoracic procedures. At Apollo Hospitals, our surgical teams have performed thousands of robotic procedures with outcomes that meet or exceed international benchmarks.</p>
      
      <h3>Is Robotic Surgery Right for You?</h3>
      <p>Not every patient or procedure is suitable for robotic surgery. Factors such as body habitus, previous surgeries, and the specific condition being treated all play a role. Our surgical teams conduct thorough evaluations to determine the optimal approach for each patient.</p>
      
      <blockquote class="blockquote border-start border-4 border-primary ps-3 my-4">
        <p class="mb-0"><em>"The precision of robotic surgery allows us to preserve critical structures like nerves and blood vessels with unprecedented accuracy, directly translating to better functional outcomes for patients."</em></p>
        <footer class="blockquote-footer mt-2">Dr. Neerav Goyal, Senior Consultant - Liver Transplant & HPB Surgery</footer>
      </blockquote>
      
      <h3>The Future of Surgical Innovation</h3>
      <p>As technology evolves, we are seeing the integration of artificial intelligence for surgical planning, augmented reality for intraoperative guidance, and haptic feedback systems that will give surgeons a sense of touch. Apollo Hospitals remains at the forefront of adopting these innovations to improve patient care.</p>
    `,
    img: 'https://images.unsplash.com/photo-1559757175-5700dde675bc?w=800&h=450&fit=crop',
    tags: ['Robotic Surgery', 'Minimally Invasive', 'Innovation', 'da Vinci']
  },
  { 
    slug: '5-signs-cardiologist', 
    title: '5 Signs You Need to See a Cardiologist', 
    category: 'Heart Health', 
    author: 'Dr. Anoop K. Ganjoo', 
    authorImg: '../img/dr-anoop-k-ganjoo.jpg',
    date: 'June 12, 2026', 
    readTime: '6 min read',
    excerpt: 'Knowing when to consult a cardiologist can save your life. Here are key warning signs you should never ignore about your heart health.',
    content: `
      <p class="lead">Heart disease remains the leading cause of death globally, yet many people delay seeking cardiac care until symptoms become severe. Early detection and intervention are critical for preventing serious cardiac events.</p>
      
      <h3>1. Chest Discomfort or Pain</h3>
      <p>Any chest pain, pressure, squeezing, or fullness—especially during exertion or stress—warrants immediate evaluation. This classic angina symptom may radiate to the arm, neck, jaw, or back.</p>
      
      <h3>2. Shortness of Breath</h3>
      <p>Unexplained breathlessness during activities that were previously easy, or shortness of breath when lying flat, can indicate heart failure or coronary artery disease.</p>
      
      <h3>3. Irregular Heartbeat</h3>
      <p>Palpitations, skipped beats, racing heart, or fluttering sensations may indicate arrhythmias such as atrial fibrillation, which increases stroke risk fivefold if untreated.</p>
      
      <h3>4. Unexplained Fatigue</h3>
      <p>Profound, unexplained exhaustion—especially if it worsens with activity—can be an early sign of heart failure or reduced cardiac output.</p>
      
      <h3>5. Swelling in Legs, Ankles, or Feet</h3>
      <p>Edema in the lower extremities often signals that the heart isn't pumping effectively, causing fluid to back up in the tissues.</p>
      
      <div class="alert alert-warning mt-4">
        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>When to Seek Emergency Care</h5>
        <p class="mb-0">Call emergency services immediately if you experience: crushing chest pain, pain radiating to arm/jaw, cold sweats, nausea with chest discomfort, or sudden severe shortness of breath.</p>
      </div>
      
      <h3>Preventive Cardiology at Apollo</h3>
      <p>Our cardiac screening programs include advanced lipid profiling, coronary calcium scoring, stress testing, and genetic risk assessment. Early identification of risk factors allows for targeted intervention before disease progresses.</p>
    `,
    img: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=450&fit=crop',
    tags: ['Cardiology', 'Heart Health', 'Prevention', 'Warning Signs']
  },
  { 
    slug: 'managing-diabetes-diet-lifestyle', 
    title: 'Managing Diabetes: Diet & Lifestyle Tips', 
    category: 'Wellness', 
    author: 'Dr. Deepak Govil', 
    authorImg: '../img/Deepak-Govil.jpg',
    date: 'June 8, 2026', 
    readTime: '7 min read',
    excerpt: 'Diabetes management goes beyond medication. Learn how diet and exercise play a crucial role in controlling blood sugar levels effectively.',
    content: `
      <p class="lead">With over 77 million adults living with diabetes in India, effective management strategies are more important than ever. While medication is essential, lifestyle modifications form the cornerstone of diabetes care.</p>
      
      <h3>The Plate Method</h3>
      <p>Visualize your plate: half filled with non-starchy vegetables, one-quarter with lean protein, and one-quarter with complex carbohydrates. This simple approach naturally balances macronutrients and controls portion sizes.</p>
      
      <h3>Carbohydrate Quality Matters</h3>
      <ul>
        <li>Choose whole grains (brown rice, quinoa, oats) over refined grains</li>
        <li>Include legumes and pulses for fiber and protein</li>
        <li>Limit added sugars and sweetened beverages</li>
        <li>Pair carbohydrates with protein or healthy fats to slow glucose absorption</li>
      </ul>
      
      <h3>The Power of Movement</h3>
      <p>Regular physical activity improves insulin sensitivity for 24-48 hours post-exercise. Aim for 150 minutes of moderate aerobic activity weekly, plus resistance training 2-3 times per week.</p>
      
      <h3>Monitoring Beyond HbA1c</h3>
      <p>Continuous glucose monitoring (CGM) and time-in-range metrics provide deeper insights than HbA1c alone, helping identify glucose variability and nocturnal hypoglycemia.</p>
      
      <h3>Apollo's Diabetes Care Program</h3>
      <p>Our multidisciplinary team includes endocrinologists, dietitians, diabetes educators, and podiatrists who create personalized care plans incorporating the latest technology and evidence-based guidelines.</p>
    `,
    img: 'https://images.unsplash.com/photo-1571772996211-2f02c9727629?w=800&h=450&fit=crop',
    tags: ['Diabetes', 'Nutrition', 'Lifestyle', 'Blood Sugar']
  },
  { 
    slug: 'future-telemedicine-india', 
    title: 'The Future of Telemedicine in India', 
    category: 'Healthcare', 
    author: 'Admin', 
    authorImg: '../img/apollo-hospitals-logo.png',
    date: 'June 5, 2026', 
    readTime: '5 min read',
    excerpt: 'Telemedicine is bridging the gap between patients and doctors across India, making quality healthcare accessible to millions in remote areas.',
    content: `
      <p class="lead">The COVID-19 pandemic accelerated telemedicine adoption by a decade. Today, virtual consultations are a permanent fixture in healthcare delivery, with particular significance for India's vast geography and diverse population.</p>
      
      <h3>Current Landscape</h3>
      <p>India's telemedicine market is projected to reach $5.4 billion by 2025, driven by smartphone penetration, affordable data, and supportive regulatory frameworks like the Telemedicine Practice Guidelines 2020.</p>
      
      <h3>Key Innovations</h3>
      <ul>
        <li><strong>AI-Powered Triage:</strong> Symptom checkers guide patients to the right specialist</li>
        <li><strong>Remote Monitoring:</strong> IoT devices transmit vital signs in real-time</li>
        <li><strong>E-Prescriptions:</strong> Digital prescriptions accepted at pharmacies nationwide</li>
        <li><strong>Multi-Language Support:</strong> Consultations in 15+ Indian languages</li>
      </ul>
      
      <h3>Challenges & Solutions</h3>
      <p>Digital literacy, connectivity in rural areas, and data privacy remain challenges. Apollo's approach includes community health worker-assisted teleconsultations, offline-first apps, and end-to-end encryption with HIPAA-compliant infrastructure.</p>
      
      <h3>The Hybrid Future</h3>
      <p>The optimal model combines virtual and in-person care—telemedicine for follow-ups, chronic disease management, and initial screening; physical visits for procedures, examinations, and complex diagnoses.</p>
    `,
    img: 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=800&h=450&fit=crop',
    tags: ['Telemedicine', 'Digital Health', 'Healthcare Access', 'Innovation']
  },
  { 
    slug: 'early-cancer-detection-screening', 
    title: 'Early Detection of Cancer: Why Screening Matters', 
    category: 'Healthcare', 
    author: 'Dr. Rukaya Mir', 
    authorImg: '../img/rukayya-mir.jpg',
    date: 'June 2, 2026', 
    readTime: '9 min read',
    excerpt: 'Regular cancer screenings can detect the disease at an early stage when treatment is most effective. Learn about recommended screening guidelines.',
    content: `
      <p class="lead">Cancer detected early is often curable. Yet, over 70% of cancers in India are diagnosed at advanced stages. Regular screening is the single most effective tool for changing this statistic.</p>
      
      <h3>Recommended Screening by Age & Gender</h3>
      <table class="table table-bordered">
        <thead><tr><th>Cancer Type</th><th>Who Should Screen</th><th>Frequency</th><th>Method</th></tr></thead>
        <tbody>
          <tr><td>Breast</td><td>Women 40+</td><td>Annually</td><td>Mammography</td></tr>
          <tr><td>Cervical</td><td>Women 25-65</td><td>Every 3-5 years</td><td>HPV DNA / Pap smear</td></tr>
          <tr><td>Colorectal</td><td>Adults 45+</td><td>Every 10 years</td><td>Colonoscopy</td></tr>
          <tr><td>Lung</td><td>Smokers 50-80</td><td>Annually</td><td>Low-dose CT</td></tr>
          <tr><td>Prostate</td><td>Men 50+</td><td>Individualized</td><td>PSA + DRE</td></tr>
          <tr><td>Oral</td><td>High-risk adults</td><td>Annually</td><td>Clinical exam</td></tr>
        </tbody>
      </table>
      
      <h3>Apollo Cancer Centres Excellence</h3>
      <p>Our centres offer comprehensive screening packages with same-day results for most tests, multidisciplinary tumor boards for complex cases, and access to clinical trials for eligible patients.</p>
    `,
    img: 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=800&h=450&fit=crop',
    tags: ['Cancer', 'Screening', 'Prevention', 'Early Detection']
  }
];

const HEALTH_PACKAGES = [
  { name: 'Basic Health Checkup', price: 2999, badge: null, tests: ['CBC', 'Blood Sugar (Fasting)', 'Lipid Profile', 'Liver Function Test', 'Kidney Function Test', 'Urine Routine', 'ECG'], duration: '2-3 hours', popular: false },
  { name: 'Comprehensive Health Package', price: 5999, badge: 'Best Value', tests: ['CBC', 'Blood Sugar (F/PP)', 'HbA1c', 'Lipid Profile', 'Liver Function Test', 'Kidney Function Test', 'Thyroid Profile', 'Vitamin D3', 'Vitamin B12', 'Urine Routine', 'ECG', 'Chest X-Ray', 'Abdominal Ultrasound'], duration: '3-4 hours', popular: true },
  { name: 'Cardiac Care Package', price: 4999, badge: null, tests: ['CBC', 'Blood Sugar (Fasting)', 'Lipid Profile', 'Liver Function Test', 'Kidney Function Test', 'ECG', '2D Echo', 'Stress Test (TMT)', 'Chest X-Ray'], duration: '3-4 hours', popular: false },
  { name: 'Diabetes Screening Package', price: 3499, badge: null, tests: ['Blood Sugar (F/PP)', 'HbA1c', 'Lipid Profile', 'Kidney Function Test', 'Liver Function Test', 'Urine Microalbumin', 'Eye Checkup (Fundus)', 'Foot Assessment'], duration: '2-3 hours', popular: false },
  { name: 'Women\'s Health Package', price: 6499, badge: null, tests: ['CBC', 'Blood Sugar (Fasting)', 'Lipid Profile', 'Thyroid Profile', 'Pap Smear', 'Mammography', 'Pelvic Ultrasound', 'Bone Density (DEXA)', 'Vitamin D3', 'Vitamin B12'], duration: '3-4 hours', popular: false },
  { name: 'Senior Citizen Package', price: 7999, badge: null, tests: ['CBC', 'Blood Sugar (F/PP)', 'HbA1c', 'Lipid Profile', 'Liver Function Test', 'Kidney Function Test', 'Thyroid Profile', 'Electrolytes', 'Vitamin D3', 'Vitamin B12', 'ECG', '2D Echo', 'Chest X-Ray', 'Abdominal Ultrasound', 'Bone Density (DEXA)'], duration: '4-5 hours', popular: false }
];

const LAB_TEST_CATEGORIES = [
  { name: 'Blood Tests', icon: 'bi-droplet-fill', desc: 'Complete blood analysis' },
  { name: 'Diabetes', icon: 'bi-activity', desc: 'Glucose & HbA1c monitoring' },
  { name: 'Thyroid', icon: 'bi-shield-fill-check', desc: 'TSH, T3, T4 & antibodies' },
  { name: 'Liver', icon: 'bi-heart-fill', desc: 'LFT - liver function tests' },
  { name: 'Kidney', icon: 'bi-droplet-half', desc: 'KFT - renal function panel' },
  { name: 'Heart', icon: 'bi-heart-pulse', desc: 'Lipid profile & cardiac markers' },
  { name: 'Vitamins', icon: 'bi-capsule', desc: 'D3, B12, Folate & more' },
  { name: 'Hormones', icon: 'bi-gender-ambiguous', desc: 'Comprehensive hormone panels' }
];

const POPULAR_LAB_TESTS = [
  { name: 'Complete Blood Count (CBC)', price: 350, category: 'Blood Tests' },
  { name: 'Blood Sugar (Fasting)', price: 80, category: 'Diabetes' },
  { name: 'HbA1c (Glycated Hemoglobin)', price: 450, category: 'Diabetes' },
  { name: 'Lipid Profile', price: 650, category: 'Heart' },
  { name: 'Thyroid Profile (TSH, T3, T4)', price: 550, category: 'Thyroid' },
  { name: 'Liver Function Test (LFT)', price: 600, category: 'Liver' },
  { name: 'Kidney Function Test (KFT)', price: 600, category: 'Kidney' },
  { name: 'Vitamin D3', price: 1200, category: 'Vitamins' }
];

const PHARMACY_CATEGORIES = [
  { name: 'Prescription Medicines', icon: 'bi-file-medical', color: '#3B82F6' },
  { name: 'OTC & Pain Relief', icon: 'bi-capsule', color: '#10B981' },
  { name: 'Vitamins & Supplements', icon: 'bi-heart-fill', color: '#F59E0B' },
  { name: 'Personal Care', icon: 'bi-person-fill', color: '#EC4899' },
  { name: 'Baby & Mother Care', icon: 'bi-emoji-smile', color: '#8B5CF6' }
];

const PHARMACY_PRODUCTS = [
  { name: 'Paracetamol 500mg (10 tabs)', price: 18, mrp: 22, discount: 18, img: 'https://images.unsplash.com/photo-1550572017-edd951b55104?w=300&h=300&fit=crop', category: 'OTC' },
  { name: 'Vitamin D3 60K IU (4 caps)', price: 120, mrp: 150, discount: 20, img: 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=300&h=300&fit=crop', category: 'Supplements' },
  { name: 'Calcium + D3 Tablets (30 tabs)', price: 185, mrp: 220, discount: 16, img: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=300&h=300&fit=crop', category: 'Supplements' },
  { name: 'BP Monitor Digital', price: 1899, mrp: 2499, discount: 24, img: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=300&h=300&fit=crop', category: 'Devices' },
  { name: 'Glucometer with 50 Strips', price: 1299, mrp: 1799, discount: 28, img: 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?w=300&h=300&fit=crop', category: 'Devices' },
  { name: 'Protein Powder 500g', price: 1499, mrp: 1999, discount: 25, img: 'https://images.unsplash.com/photo-1593079831268-3381b0db4a77?w=300&h=300&fit=crop', category: 'Supplements' }
];