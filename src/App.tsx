import React, { useEffect, useRef, useState } from 'react';

type PageKey = 'home' | 'about' | 'treatments' | 'doctor' | 'gallery' | 'contact';
type EmblemKey = 'rct' | 'implant' | 'crown' | 'braces' | 'whitening' | 'veneers';

interface TreatmentItem {
  slug: string;
  title: string;
  category: string;
  shortDesc: string;
  detailedDesc: string;
  imageSrc: string;
  emblemKey: EmblemKey;
}

interface GalleryItem {
  id: number;
  title: string;
  category: string;
  caption: string;
  imageSrc: string;
}

const HERO_IMG = '/src/assets/images/hero_dentist_patient_1796130732022.jpg';
const SUITE_IMG = '/src/assets/images/clinic_suite_light_1796130733667.jpg';
const DOCTOR_PORTRAIT_IMG = '/src/assets/images/doctor_portrait_1796134336881.jpg';
const RECEPTION_IMG = '/src/assets/images/clinic_reception_1796134337686.jpg';
const CONSULTATION_IMG = '/src/assets/images/dental_care_consultation_1796134338336.jpg';
const IMG_RCT = '/src/assets/images/treatment_rct_1796129762088.jpg';
const IMG_IMPLANT = '/src/assets/images/treatment_implant_1796129761902.jpg';
const IMG_CROWN = '/src/assets/images/treatment_crown_1796129763093.jpg';
const IMG_BRACES = '/src/assets/images/treatment_braces_1796129763053.jpg';
const IMG_WHITENING = '/src/assets/images/treatment_whitening_1796129763233.jpg';
const IMG_VENEERS = '/src/assets/images/treatment_veneers_1796129763566.jpg';

const CLINIC = {
  name: "Dr. Gupta's Dental Clinic",
  phone: '085659 09989',
  telHref: '+918565909989',
  whatsapp: '918565909989',
  address:
    'Shop No. 1 (Basement), Haaji Aftab Market, Near Reliance Smart Point, Kalindipuram, Prayagraj, Uttar Pradesh 211015, India.',
  googleProfileUrl: 'https://share.google/o5O2XS1yXHr92odNp',
  mapEmbedQuery:
    "Dr. Gupta's Dental Clinic, Shop No. 1, Haaji Aftab Market, Kalindipuram, Prayagraj, Uttar Pradesh 211015",
  rating: '4.9',
  reviewsCount: '1,046',
};

const OPENING_HOURS = [
  { day: 'Monday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Tuesday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Wednesday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Thursday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Friday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Saturday', hours: '10:00 AM – 9:00 PM' },
  { day: 'Sunday', hours: '10:00 AM – 2:00 PM' },
];

const TREATMENTS: TreatmentItem[] = [
  {
    slug: 'root-canal-treatment',
    title: 'Root Canal Treatment (RCT)',
    category: 'Restorative Care',
    shortDesc:
      'Focused endodontic care designed to clean infected tooth pulp, relieve discomfort, and preserve your natural tooth structure.',
    detailedDesc:
      'Root canal therapy addresses inflammation or infection inside the tooth. During a consultation, the dentist evaluates the tooth and discusses each step clearly, including post-treatment restoration options to help protect the treated tooth for everyday chewing.',
    imageSrc: IMG_RCT,
    emblemKey: 'rct',
  },
  {
    slug: 'dental-implants',
    title: 'Dental Implants',
    category: 'Tooth Replacement',
    shortDesc:
      'Fixed tooth replacement solutions designed to support missing teeth and restore natural biting balance.',
    detailedDesc:
      'Dental implants provide a stable foundation for replacement teeth when one or more natural teeth are missing. Your dentist will evaluate bone support, oral health, and suitability during an in-clinic examination before recommending a personalized treatment plan.',
    imageSrc: IMG_IMPLANT,
    emblemKey: 'implant',
  },
  {
    slug: 'dental-crowns',
    title: 'Dental Crowns',
    category: 'Prosthetic Dentistry',
    shortDesc:
      'Custom-fitted tooth restorations that cover and protect weakened, cracked, or heavily restored teeth.',
    detailedDesc:
      'A dental crown encases the visible portion of a tooth to help reinforce its structure and restore shape and alignment. Material choices and preparation steps are explained in detail during your visit so you know what to expect.',
    imageSrc: IMG_CROWN,
    emblemKey: 'crown',
  },
  {
    slug: 'orthodontic-braces',
    title: 'Braces & Alignment',
    category: 'Orthodontic Care',
    shortDesc:
      'Guided orthodontic planning to gradually align crowded, spaced, or misaligned teeth for balanced bite function.',
    detailedDesc:
      'Orthodontic care addresses both tooth alignment and jaw bite harmony. Following an assessment of your teeth and bite, the clinic outlines appropriate alignment options and expected follow-up schedules.',
    imageSrc: IMG_BRACES,
    emblemKey: 'braces',
  },
  {
    slug: 'teeth-whitening',
    title: 'Teeth Whitening',
    category: 'Aesthetic Care',
    shortDesc:
      'Supervised shade-brightening procedures aimed at gently lifting surface stains while prioritizing enamel comfort.',
    detailedDesc:
      'Professional teeth whitening begins with an oral checkup to confirm teeth and gums are healthy before treatment. The clinic advises on realistic shade expectations and everyday care to maintain a clean, natural appearance.',
    imageSrc: IMG_WHITENING,
    emblemKey: 'whitening',
  },
  {
    slug: 'dental-veneers',
    title: 'Dental Veneers',
    category: 'Aesthetic Care',
    shortDesc:
      'Thin, custom-crafted front-surface restorations designed to refine the contour, spacing, and appearance of visible teeth.',
    detailedDesc:
      'Veneers are tailored restorations placed over the front surface of selected teeth to address chips, minor gaps, or uneven contours. Every case is planned conservatively after examining enamel condition.',
    imageSrc: IMG_VENEERS,
    emblemKey: 'veneers',
  },
];

const GALLERY_ITEMS: GalleryItem[] = [
  {
    id: 1,
    title: 'Patient Consultation & Dental Care',
    category: 'Clinic Care',
    caption: "Warm, attentive consultation environment at Dr. Gupta's Dental Clinic.",
    imageSrc: HERO_IMG,
  },
  {
    id: 2,
    title: 'Serene Treatment Atmosphere',
    category: 'Clinic Care',
    caption: 'Bright, calm dental care atmosphere designed for patient comfort.',
    imageSrc: SUITE_IMG,
  },
  {
    id: 3,
    title: 'Welcoming Clinic Reception',
    category: 'Clinic Care',
    caption: 'Clean, organized reception area welcoming patients in Kalindipuram.',
    imageSrc: RECEPTION_IMG,
  },
  {
    id: 4,
    title: 'Patient-First Consultation Guidance',
    category: 'Clinic Care',
    caption: 'Clear, unhurried clinical discussions tailored around patient comfort.',
    imageSrc: CONSULTATION_IMG,
  },
  {
    id: 5,
    title: 'Endodontic Root Canal Study',
    category: 'Restorative Visuals',
    caption: 'Illustrative model showing precision root canal preservation.',
    imageSrc: IMG_RCT,
  },
  {
    id: 6,
    title: 'Titanium Implant & Ceramic Crown',
    category: 'Restorative Visuals',
    caption: 'Illustrative titanium dental implant and porcelain crown pairing.',
    imageSrc: IMG_IMPLANT,
  },
  {
    id: 7,
    title: 'Handcrafted Porcelain Crowns',
    category: 'Prosthetic Visuals',
    caption: 'Illustrative custom-shaded ceramic dental crown restorations.',
    imageSrc: IMG_CROWN,
  },
  {
    id: 8,
    title: 'Porcelain Veneers & Shade Guide',
    category: 'Aesthetic Visuals',
    caption: 'Illustrative ultra-thin veneers matched to natural tooth shades.',
    imageSrc: IMG_VENEERS,
  },
];

function TreatmentEmblem({ kind }: { kind: EmblemKey }) {
  switch (kind) {
    case 'rct':
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path
            d="M10 6.5C8 6.5 6.5 8 6.8 10.6C7.1 13.6 8.3 17 9 19.6C9.3 20.4 10.2 20.4 10.5 19L11.4 15.2H12.6L13.5 19C13.8 20.4 14.7 20.4 15 19.6C15.7 17 16.9 13.6 17.2 10.6C17.5 8 16 6.5 14 6.5C13.1 6.5 12.6 7.2 12 7.2C11.4 7.2 10.9 6.5 10 6.5Z"
            stroke="currentColor"
            strokeWidth="1.6"
            strokeLinejoin="round"
          />
          <path d="M10 10.5V16M14 10.5V16" stroke="var(--accent-gold)" strokeWidth="1.5" strokeLinecap="round" />
        </svg>
      );
    case 'implant':
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path
            d="M8.5 5.5C8.5 4.2 15.5 4.2 15.5 5.5C15.8 7.8 14.6 9.5 12 9.5C9.4 9.5 8.2 7.8 8.5 5.5Z"
            stroke="currentColor"
            strokeWidth="1.6"
          />
          <path d="M10 11.5H14L13.4 19.5C13.3 20.2 10.7 20.2 10.6 19.5L10 11.5Z" stroke="var(--accent-gold)" strokeWidth="1.5" />
          <path d="M9.6 14L14.4 13.4M9.8 16.5L14.2 15.9" stroke="currentColor" strokeWidth="1.4" strokeLinecap="round" />
        </svg>
      );
    case 'crown':
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path d="M5.5 9L8 6L12 8.2L16 6L18.5 9L17 14.5H7L5.5 9Z" stroke="var(--accent-gold)" strokeWidth="1.6" strokeLinejoin="round" />
          <path d="M7.5 17H16.5" stroke="currentColor" strokeWidth="1.6" strokeLinecap="round" />
          <path d="M8.5 17C8.5 19.2 9.8 20.5 12 20.5C14.2 20.5 15.5 19.2 15.5 17" stroke="currentColor" strokeWidth="1.4" strokeDasharray="2 2" />
        </svg>
      );
    case 'braces':
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path d="M3.5 12Q12 14 20.5 12" stroke="var(--accent-gold)" strokeWidth="1.5" strokeLinecap="round" />
          <rect x="5" y="9" width="4" height="6" rx="1.2" stroke="currentColor" strokeWidth="1.5" />
          <rect x="10" y="9.2" width="4" height="6" rx="1.2" stroke="currentColor" strokeWidth="1.5" />
          <rect x="15" y="9" width="4" height="6" rx="1.2" stroke="currentColor" strokeWidth="1.5" />
        </svg>
      );
    case 'whitening':
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path
            d="M8 7.5C6.5 7.5 5.8 9.2 6.2 11.6C6.7 14.4 8 17.5 8.8 19.4C9.2 20.2 10 20 10.4 18.8L11.4 15.5H12.6L13.6 18.8C14 20 14.8 20.2 15.2 19.4C16 17.5 17.3 14.4 17.8 11.6C18.2 9.2 17.5 7.5 16 7.5C14.8 7.5 13.8 8.4 12 8.4C10.2 8.4 9.2 7.5 8 7.5Z"
            stroke="currentColor"
            strokeWidth="1.6"
          />
          <path d="M18 4.5L18.6 6L20 6.5L18.6 7L18 8.5L17.4 7L16 6.5L17.4 6Z" stroke="var(--accent-gold)" strokeWidth="1.3" strokeLinejoin="round" />
        </svg>
      );
    case 'veneers':
    default:
      return (
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true">
          <path d="M7.5 6.5C7.5 5.2 16.5 5.2 16.5 6.5L17 15.5C17 17.8 14.8 19.2 12 19.2C9.2 19.2 7 17.8 7 15.5L7.5 6.5Z" stroke="currentColor" strokeWidth="1.6" />
          <path d="M9.5 7.5C9.5 6.5 14.5 6.5 14.5 7.5L14.8 14.5" stroke="var(--accent-gold)" strokeWidth="1.5" strokeLinecap="round" />
        </svg>
      );
  }
}

function BrandLockup() {
  return (
    <>
      <span className="brand-crest" aria-hidden="true">
        <svg viewBox="0 0 46 46" width="40" height="40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="23" cy="23" r="20.5" stroke="url(#dgBlueTealGradPreview)" strokeWidth="1.35" />
          <circle cx="23" cy="23" r="16.5" stroke="var(--accent-cyan-soft)" strokeOpacity="0.28" strokeWidth="0.9" />
          <path
            d="M15.5 17.5C15.5 14.8 17.5 13.5 19.6 13.5C21.1 13.5 22 14.3 23 14.3C24 14.3 24.9 13.5 26.4 13.5C28.5 13.5 30.5 14.8 30.5 17.5C30.5 22.1 27.9 28.4 26.2 31.2C25.6 32.1 24.4 31.9 24.1 30.8L23.3 26.3C23.1 25.5 22.9 25.5 22.7 26.3L21.9 30.8C21.6 31.9 20.4 32.1 19.8 31.2C18.1 28.4 15.5 22.1 15.5 17.5Z"
            fill="url(#dgBlueTealGradPreview)"
            fillOpacity="0.18"
            stroke="url(#dgBlueTealGradPreview)"
            strokeWidth="1.5"
            strokeLinejoin="round"
          />
          <path d="M17.5 20.2C19.6 21.8 22.4 22.2 26.2 20.8" stroke="var(--accent-cyan-soft)" strokeWidth="1.35" strokeLinecap="round" />
          <defs>
            <linearGradient id="dgBlueTealGradPreview" x1="6" y1="6" x2="40" y2="40" gradientUnits="userSpaceOnUse">
              <stop stopColor="#38BDF8" />
              <stop offset="1" stopColor="#14B8A6" />
            </linearGradient>
          </defs>
        </svg>
      </span>
      <span className="brand-wordmark">
        <span className="brand-title">Dr. Gupta’s</span>
        <span className="brand-sub">Dental Clinic</span>
      </span>
    </>
  );
}

function InteractiveTooth3D() {
  const canvasRef = useRef<HTMLCanvasElement | null>(null);
  const [hasWebGL, setHasWebGL] = useState(false);

  useEffect(() => {
    const canvas = canvasRef.current;
    const THREE = (window as unknown as { THREE?: Record<string, any> }).THREE;
    if (!canvas || !THREE) return;

    const prefersReduced = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    let renderer: any;
    try {
      renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch {
      return;
    }

    setHasWebGL(true);
    const container = canvas.parentElement!;
    const width = container.clientWidth || 440;
    const height = container.clientHeight || 440;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setSize(width, height, false);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.12;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 100);
    camera.position.set(0.2, 0.45, 6.7);
    camera.lookAt(0, -0.05, 0);

    scene.add(new THREE.HemisphereLight(0xeef8ff, 0x0b1d36, 1.15));
    const keyLight = new THREE.DirectionalLight(0xfff9f0, 2.2);
    keyLight.position.set(4.5, 6.5, 5.2);
    scene.add(keyLight);

    const skyRim = new THREE.DirectionalLight(0x38bdf8, 1.55);
    skyRim.position.set(-4.8, 2.8, -3.5);
    scene.add(skyRim);

    const tealFill = new THREE.PointLight(0x14b8a6, 1.35, 16);
    tealFill.position.set(3.2, -2.2, 2.5);
    scene.add(tealFill);

    const toothRig = new THREE.Group();
    const toothGroup = new THREE.Group();
    toothGroup.scale.setScalar(1.02);
    toothGroup.position.y = 0.15;
    toothRig.add(toothGroup);
    scene.add(toothRig);

    const enamelMaterial = new THREE.MeshPhysicalMaterial({
      color: 0xfffdf9,
      roughness: 0.11,
      metalness: 0.02,
      clearcoat: 1.0,
      clearcoatRoughness: 0.07,
      ior: 1.55,
      reflectivity: 0.92,
    });

    const collarMaterial = new THREE.MeshPhysicalMaterial({
      color: 0xf7efe0,
      roughness: 0.24,
      metalness: 0.02,
      clearcoat: 0.55,
      clearcoatRoughness: 0.18,
    });

    const rootMaterial = new THREE.MeshPhysicalMaterial({
      color: 0xf1e7d5,
      roughness: 0.34,
      metalness: 0.03,
      clearcoat: 0.3,
      clearcoatRoughness: 0.28,
    });

    const crownGeo = new THREE.SphereGeometry(1.16, 72, 54);
    const pos = crownGeo.attributes.position;
    const v = new THREE.Vector3();
    for (let i = 0; i < pos.count; i++) {
      v.fromBufferAttribute(pos, i);
      let { x: nx, y: ny, z: nz } = v;
      if (ny > 0) {
        const rHoriz = Math.sqrt(nx * nx + nz * nz);
        const angle = Math.atan2(nz, nx);
        const cuspBoost = 0.2 * Math.pow(Math.cos(2 * angle), 2) * Math.min(1, rHoriz);
        const fossaDip = -0.25 * Math.exp(-(rHoriz * rHoriz) * 2.5);
        ny = ny * 0.8 + cuspBoost + fossaDip;
      } else {
        const taper = 1.0 - Math.abs(ny) * 0.24;
        nx *= taper;
        nz *= taper;
        ny *= 0.9;
      }
      pos.setXYZ(i, nx * 1.05, ny + 0.52, nz * 0.95);
    }
    crownGeo.computeVertexNormals();
    toothGroup.add(new THREE.Mesh(crownGeo, enamelMaterial));

    const collarPts = [
      new THREE.Vector2(0.01, -0.22),
      new THREE.Vector2(0.62, -0.18),
      new THREE.Vector2(0.84, 0),
      new THREE.Vector2(0.8, 0.14),
      new THREE.Vector2(0.01, 0.14),
    ];
    const collarMesh = new THREE.Mesh(new THREE.LatheGeometry(collarPts, 48), collarMaterial);
    collarMesh.scale.set(1.03, 1, 0.92);
    collarMesh.position.y = -0.08;
    toothGroup.add(collarMesh);

    const rootSpecs = [
      { start: new THREE.Vector3(-0.36, -0.05, 0.24), mid: new THREE.Vector3(-0.46, -0.78, 0.28), end: new THREE.Vector3(-0.34, -1.52, 0.18), rTop: 0.33 },
      { start: new THREE.Vector3(0.36, -0.05, 0.24), mid: new THREE.Vector3(0.46, -0.78, 0.28), end: new THREE.Vector3(0.32, -1.52, 0.18), rTop: 0.33 },
      { start: new THREE.Vector3(0, -0.05, -0.32), mid: new THREE.Vector3(0.02, -0.82, -0.44), end: new THREE.Vector3(0, -1.58, -0.28), rTop: 0.36 },
    ];

    rootSpecs.forEach((spec) => {
      const curve = new THREE.CatmullRomCurve3([spec.start, spec.mid, spec.end]);
      const tubeGeo = new THREE.TubeGeometry(curve, 26, spec.rTop, 20, false);
      const tPos = tubeGeo.attributes.position;
      const pVec = new THREE.Vector3();
      const cVec = new THREE.Vector3();
      for (let k = 0; k < tPos.count; k++) {
        const ty = tPos.getY(k);
        const frac = Math.min(1, Math.max(0, -ty / 1.6));
        curve.getPointAt(frac, cVec);
        pVec.set(tPos.getX(k) - cVec.x, tPos.getY(k) - cVec.y, tPos.getZ(k) - cVec.z);
        const scale = Math.max(0.14, 1 - Math.pow(frac, 1.15) * 0.86);
        tPos.setXYZ(k, cVec.x + pVec.x * scale, cVec.y + pVec.y * scale, cVec.z + pVec.z * scale);
      }
      tubeGeo.computeVertexNormals();
      toothGroup.add(new THREE.Mesh(tubeGeo, rootMaterial));

      const tipMesh = new THREE.Mesh(new THREE.SphereGeometry(spec.rTop * 0.15, 16, 12), rootMaterial);
      tipMesh.position.copy(spec.end);
      toothGroup.add(tipMesh);
    });

    const ring1 = new THREE.Mesh(
      new THREE.TorusGeometry(2.02, 0.02, 18, 120),
      new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.25, metalness: 0.55, transparent: true, opacity: 0.72 })
    );
    ring1.rotation.set(Math.PI * 0.42, 0.26, 0.18);
    toothRig.add(ring1);

    const ring2 = new THREE.Mesh(
      new THREE.TorusGeometry(2.32, 0.014, 14, 120),
      new THREE.MeshStandardMaterial({ color: 0x14b8a6, roughness: 0.28, metalness: 0.48, transparent: true, opacity: 0.62 })
    );
    ring2.rotation.set(-Math.PI * 0.36, -0.34, 0.42);
    toothRig.add(ring2);

    const ring3 = new THREE.Mesh(
      new THREE.TorusGeometry(2.58, 0.011, 14, 120),
      new THREE.MeshStandardMaterial({ color: 0x93c5fd, roughness: 0.3, metalness: 0.45, transparent: true, opacity: 0.44 })
    );
    ring3.rotation.set(Math.PI * 0.22, 0.48, -0.25);
    toothRig.add(ring3);

    const beadGeo = new THREE.SphereGeometry(0.06, 16, 16);
    const beadCyan = new THREE.MeshStandardMaterial({ color: 0x5eead4, emissive: 0x14b8a6, emissiveIntensity: 0.65, roughness: 0.15 });
    const bead1 = new THREE.Mesh(beadGeo, beadCyan);
    bead1.position.set(2.02, 0, 0);
    ring1.add(bead1);
    const bead2 = new THREE.Mesh(beadGeo, beadCyan);
    bead2.position.set(-2.32, 0, 0);
    ring2.add(bead2);

    const pedestal = new THREE.Mesh(
      new THREE.RingGeometry(0.75, 1.35, 64),
      new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.18, side: THREE.DoubleSide })
    );
    pedestal.rotation.x = -Math.PI / 2;
    pedestal.position.y = -1.85;
    scene.add(pedestal);

    let isDragging = false;
    let prevX = 0;
    let prevY = 0;
    let dragYaw = 0;
    let dragPitch = 0;
    let hoverX = 0;
    let hoverY = 0;

    const onDown = (ev: PointerEvent) => {
      isDragging = true;
      prevX = ev.clientX;
      prevY = ev.clientY;
    };
    const onUp = () => {
      isDragging = false;
    };
    const onMove = (ev: PointerEvent) => {
      const rect = container.getBoundingClientRect();
      hoverX = ((ev.clientX - rect.left) / rect.width - 0.5) * 0.55;
      hoverY = ((ev.clientY - rect.top) / rect.height - 0.5) * 0.35;
      if (isDragging) {
        dragYaw += (ev.clientX - prevX) * 0.011;
        dragPitch = Math.max(-0.55, Math.min(0.55, dragPitch + (ev.clientY - prevY) * 0.008));
        prevX = ev.clientX;
        prevY = ev.clientY;
      }
    };
    const onLeave = () => {
      hoverX = 0;
      hoverY = 0;
    };
    const onResize = () => {
      const w = container.clientWidth || 440;
      const h = container.clientHeight || 440;
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h, false);
    };

    container.addEventListener('pointerdown', onDown);
    window.addEventListener('pointerup', onUp);
    container.addEventListener('pointermove', onMove);
    container.addEventListener('pointerleave', onLeave);
    window.addEventListener('resize', onResize);

    const clock = new THREE.Clock();
    let rafId = 0;
    const animate = () => {
      const t = clock.getElapsedTime();
      if (!prefersReduced) {
        toothRig.rotation.y += (t * 0.32 + dragYaw + hoverX - toothRig.rotation.y) * 0.07;
        toothRig.rotation.x += (dragPitch + hoverY - toothRig.rotation.x) * 0.07;
        toothRig.position.y = Math.sin(t * 1.35) * 0.08;
        ring1.rotation.z = 0.18 + t * 0.18;
        ring2.rotation.z = 0.42 - t * 0.13;
        ring3.rotation.z = -0.25 + t * 0.1;
      }
      renderer.render(scene, camera);
      if (!prefersReduced) {
        rafId = requestAnimationFrame(animate);
      }
    };
    animate();

    return () => {
      cancelAnimationFrame(rafId);
      container.removeEventListener('pointerdown', onDown);
      window.removeEventListener('pointerup', onUp);
      container.removeEventListener('pointermove', onMove);
      container.removeEventListener('pointerleave', onLeave);
      window.removeEventListener('resize', onResize);
      renderer.dispose();
    };
  }, []);

  return (
    <div className="hero-visual-stage">
      <div className="tooth-3d-frame">
        <canvas ref={canvasRef} id="toothCanvas" aria-label="Interactive 3D multi-root anatomical molar model" />
        {!hasWebGL && (
          <svg className="tooth-fallback-svg" viewBox="0 0 120 140" fill="none" aria-hidden="true">
            <path
              d="M38 18C22 18 14 32 16 52C18 76 28 102 36 122C39 130 47 128 50 118L58 88C59 84 61 84 62 88L70 118C73 128 81 130 84 122C92 102 102 76 104 52C106 32 98 18 82 18C72 18 67 24 60 24C53 24 48 18 38 18Z"
              stroke="currentColor"
              strokeWidth="2.5"
            />
            <path d="M35 44C44 52 54 53 60 50" stroke="var(--accent-pastel-ink)" strokeWidth="2" strokeLinecap="round" />
          </svg>
        )}
      </div>
      <p className="tooth-stage-caption">Interactive 3D Molar Anatomy · Drag to rotate or move cursor to inspect</p>
    </div>
  );
}

function SectionWave({ topBg, fillColor, flipped }: { topBg: string; fillColor: string; flipped?: boolean }) {
  return (
    <div className="section-wave" aria-hidden="true" style={{ background: topBg }}>
      <svg viewBox="0 0 1440 44" preserveAspectRatio="none">
        <path
          d={flipped ? 'M0,26 C420,0 1020,44 1440,16 L1440,44 L0,44 Z' : 'M0,18 C360,44 1080,0 1440,26 L1440,44 L0,44 Z'}
          fill={fillColor}
        />
      </svg>
    </div>
  );
}

export default function App() {
  const [page, setPage] = useState<PageKey>('home');
  const [theme, setTheme] = useState<'navy' | 'light'>('navy');
  const [drawerOpen, setDrawerOpen] = useState(false);
  const [treatmentFilter, setTreatmentFilter] = useState<string>('all');
  const [expandedTreatment, setExpandedTreatment] = useState<Record<string, boolean>>({});
  const [modalTreatment, setModalTreatment] = useState<TreatmentItem | null>(null);
  const [galleryCategory, setGalleryCategory] = useState<string>('all');
  const [lightboxIndex, setLightboxIndex] = useState<number | null>(null);

  const [selectedTreatment, setSelectedTreatment] = useState('General Dental Consultation');
  const [patientName, setPatientName] = useState('');
  const [phone, setPhone] = useState('');
  const [preferredDate, setPreferredDate] = useState(() => new Date().toISOString().split('T')[0]);
  const [preferredTime, setPreferredTime] = useState('');
  const [message, setMessage] = useState('');
  const [formError, setFormError] = useState('');
  const [formSuccess, setFormSuccess] = useState('');

  useEffect(() => {
    try {
      const saved = localStorage.getItem('dgdc_theme_v3');
      const initial = saved === 'light' ? 'light' : 'navy';
      setTheme(initial);
      document.documentElement.setAttribute('data-theme', initial);
    } catch {
      document.documentElement.setAttribute('data-theme', 'navy');
    }
  }, []);

  const treatmentCategories = Array.from(new Set(TREATMENTS.map((t) => t.category)));
  const filteredTreatments =
    treatmentFilter === 'all' ? TREATMENTS : TREATMENTS.filter((t) => t.category === treatmentFilter);

  const galleryCategories = Array.from(new Set(GALLERY_ITEMS.map((g) => g.category)));
  const filteredGallery =
    galleryCategory === 'all' ? GALLERY_ITEMS : GALLERY_ITEMS.filter((g) => g.category === galleryCategory);

  useEffect(() => {
    const onKey = (ev: KeyboardEvent) => {
      if (ev.key === 'Escape') {
        setModalTreatment(null);
        setLightboxIndex(null);
      }
      if (lightboxIndex !== null && filteredGallery.length > 0) {
        if (ev.key === 'ArrowLeft') {
          setLightboxIndex((prev) => (prev === null ? 0 : (prev - 1 + filteredGallery.length) % filteredGallery.length));
        }
        if (ev.key === 'ArrowRight') {
          setLightboxIndex((prev) => (prev === null ? 0 : (prev + 1) % filteredGallery.length));
        }
      }
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [lightboxIndex, filteredGallery.length]);

  const toggleTheme = () => {
    const next = theme === 'navy' ? 'light' : 'navy';
    setTheme(next);
    document.documentElement.setAttribute('data-theme', next);
    try {
      localStorage.setItem('dgdc_theme_v3', next);
    } catch {
      // ignore
    }
  };

  const navigateTo = (target: PageKey, treatmentName?: string) => {
    setPage(target);
    if (treatmentName) {
      setSelectedTreatment(treatmentName);
    }
    setDrawerOpen(false);
    setModalTreatment(null);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleEnquirySubmit = (ev: React.FormEvent) => {
    ev.preventDefault();
    setFormError('');
    setFormSuccess('');

    const digits = phone.replace(/\D+/g, '');
    if (patientName.trim().length < 2) {
      setFormError('Please enter the patient name.');
      return;
    }
    if (digits.length < 10 || digits.length > 15) {
      setFormError('Please enter a valid 10-digit phone number.');
      return;
    }
    if (!preferredDate) {
      setFormError('Please choose a preferred appointment date.');
      return;
    }
    if (!preferredTime) {
      setFormError('Please choose a preferred time window.');
      return;
    }

    setFormSuccess(
      `Thank you, ${patientName.trim()}. Your enquiry for ${preferredDate} (${preferredTime}) has been recorded in this interactive preview. In the Hostinger PHP + MySQL deployment, this submits to MySQL and appears in the clinic Admin Panel.`
    );
    setPatientName('');
    setPhone('');
    setMessage('');
  };

  const waUrl = `https://wa.me/${CLINIC.whatsapp}?text=${encodeURIComponent(
    `Hello, I would like to enquire about an appointment at ${CLINIC.name}.`
  )}`;
  const mapSrc = `https://maps.google.com/maps?q=${encodeURIComponent(CLINIC.mapEmbedQuery)}&t=&z=16&ie=UTF8&iwloc=&output=embed`;
  const activeLightboxItem = lightboxIndex !== null ? filteredGallery[lightboxIndex] ?? null : null;

  return (
    <div>
      <header className="site-header">
        <div className="container header-inner">
          <a
            href="#home"
            className="brand-lockup"
            onClick={(e) => {
              e.preventDefault();
              navigateTo('home');
            }}
          >
            <BrandLockup />
          </a>

          <nav className="primary-nav" aria-label="Main navigation">
            {(['home', 'about'] as PageKey[]).map((key) => (
              <a
                key={key}
                href={`#${key}`}
                className={`nav-link ${page === key ? 'is-active' : ''}`}
                onClick={(e) => {
                  e.preventDefault();
                  navigateTo(key);
                }}
              >
                {key === 'home' ? 'Home' : 'About'}
              </a>
            ))}

            <div className="nav-dropdown">
              <a
                href="#treatments"
                className={`nav-link nav-dropdown-trigger ${page === 'treatments' ? 'is-active' : ''}`}
                onClick={(e) => {
                  e.preventDefault();
                  navigateTo('treatments');
                }}
              >
                <span>Treatments</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                  <polyline points="6 9 12 15 18 9" />
                </svg>
              </a>
              <div className="dropdown-menu" role="menu">
                <a
                  href="#treatments"
                  className="dropdown-item dropdown-item-all"
                  onClick={(e) => {
                    e.preventDefault();
                    navigateTo('treatments');
                  }}
                >
                  All Treatments
                </a>
                <div className="dropdown-divider" />
                {TREATMENTS.map((t) => (
                  <a
                    key={t.slug}
                    href={`#${t.slug}`}
                    className="dropdown-item"
                    onClick={(e) => {
                      e.preventDefault();
                      navigateTo('treatments');
                    }}
                  >
                    {t.title}
                  </a>
                ))}
              </div>
            </div>

            {(['doctor', 'gallery', 'contact'] as PageKey[]).map((key) => (
              <a
                key={key}
                href={`#${key}`}
                className={`nav-link ${page === key ? 'is-active' : ''}`}
                onClick={(e) => {
                  e.preventDefault();
                  navigateTo(key);
                }}
              >
                {key.charAt(0).toUpperCase() + key.slice(1)}
              </a>
            ))}
          </nav>

          <div className="header-actions">
            <a href={`tel:${CLINIC.telHref}`} className="header-call-link">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
              </svg>
              <span className="tabular-nums">{CLINIC.phone}</span>
            </a>

            <button
              type="button"
              className="theme-toggle"
              onClick={toggleTheme}
              aria-label="Toggle Deep Navy / Daylight Mist Theme"
            >
              {theme === 'navy' ? (
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
                  <circle cx="12" cy="12" r="4" />
                  <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                </svg>
              ) : (
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8">
                  <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                </svg>
              )}
            </button>

            <button type="button" className="btn btn-primary header-cta" onClick={() => navigateTo('contact')}>
              Book Appointment
            </button>

            <button
              type="button"
              className="mobile-menu-btn"
              onClick={() => setDrawerOpen(true)}
              aria-label="Open navigation menu"
            >
              <span />
              <span />
            </button>
          </div>
        </div>
      </header>

      <div className={`mobile-drawer ${drawerOpen ? 'is-open' : ''}`} aria-hidden={!drawerOpen}>
        <div className="mobile-drawer-backdrop" onClick={() => setDrawerOpen(false)} />
        <div className="mobile-drawer-panel">
          <div className="mobile-drawer-top">
            <span className="brand-title">{CLINIC.name}</span>
            <button type="button" className="drawer-close-btn" onClick={() => setDrawerOpen(false)} aria-label="Close menu">
              &times;
            </button>
          </div>
          <nav className="mobile-nav-list">
            {(['home', 'about', 'treatments', 'doctor', 'gallery', 'contact'] as PageKey[]).map((key) => (
              <a
                key={key}
                href={`#${key}`}
                className={`mobile-nav-link ${page === key ? 'is-active' : ''}`}
                onClick={(e) => {
                  e.preventDefault();
                  navigateTo(key);
                }}
              >
                {key === 'contact' ? 'Contact & Appointment' : key.charAt(0).toUpperCase() + key.slice(1)}
              </a>
            ))}
          </nav>
          <div className="mobile-drawer-footer">
            <button type="button" className="btn btn-primary btn-full" onClick={() => navigateTo('contact')}>
              Book Appointment
            </button>
            <div className="mobile-utility-row">
              <a href={`tel:${CLINIC.telHref}`} className="btn btn-outline btn-full">
                Call {CLINIC.phone}
              </a>
              <a href={waUrl} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-full">
                WhatsApp
              </a>
            </div>
          </div>
        </div>
      </div>

      <main id="main-content">
        {page === 'home' && (
          <>
            {/* 1. Luminous Seamless Hero */}
            <section className="hero-luminous">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-120px', left: '-100px' }} aria-hidden="true" />
              <div
                className="ambient-orb ambient-orb-champagne"
                style={{ bottom: '-140px', left: '26%' }}
                aria-hidden="true"
              />

              <div className="container hero-content-wrap">
                <div className="hero-seamless-media">
                  <img
                    src={HERO_IMG}
                    alt="Indian dentist gently consulting with a smiling female patient in a warm, sunlit dental suite"
                  />
                </div>
                <div className="hero-veil-left" aria-hidden="true" />
                <div className="hero-veil-bottom" aria-hidden="true" />

                <div className="hero-copy-block">
                  <span className="eyebrow">Kalindipuram · Prayagraj</span>
                  <h1 className="hero-title">
                    A Healthier Smile <span className="display-italic">Starts Here.</span>
                  </h1>
                  <p className="hero-subtitle">
                    Thoughtful, patient-centered dentistry in Kalindipuram, Prayagraj. From everyday checkups to
                    restorative and aesthetic care, every visit is guided by clarity, comfort, and attentive clinical
                    judgement.
                  </p>
                  <div className="hero-cta-row">
                    <button type="button" className="btn btn-primary btn-lg" onClick={() => navigateTo('contact')}>
                      Book An Appointment
                    </button>
                    <button type="button" className="btn btn-outline btn-lg" onClick={() => navigateTo('treatments')}>
                      Explore Treatments
                    </button>
                  </div>
                  <div className="hero-proof-line">
                    <span className="tabular-nums">
                      <strong>{CLINIC.rating}</strong>
                    </span>
                    <span className="rating-stars">★★★★★</span>
                    <span className="hero-proof-sep">|</span>
                    <span className="tabular-nums">{CLINIC.reviewsCount} Google Reviews</span>
                    <span className="hero-proof-sep">·</span>
                    <a
                      href={CLINIC.googleProfileUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="hero-proof-link"
                    >
                      Read Reviews On Google
                    </a>
                  </div>
                </div>

                <div className="hero-glass-note">
                  <div className="hero-glass-label">Kalindipuram Clinic Hours</div>
                  <div className="hero-glass-title tabular-nums">Mon–Sat: 10 AM – 9 PM</div>
                  <div className="hero-glass-meta tabular-nums">Sunday: 10 AM – 2 PM · Haaji Aftab Market</div>
                </div>
              </div>
            </section>

            <SectionWave topBg="var(--bg-primary)" fillColor="var(--bg-pastel-wash)" />

            {/* 2. Calm Clinic Environment & Care Storytelling */}
            <section className="section section-pastel">
              <div
                className="ambient-orb ambient-orb-blue"
                style={{ top: '-80px', right: '-120px' }}
                aria-hidden="true"
              />
              <div className="container studio-story-grid">
                <div>
                  <span className="eyebrow">Thoughtful Care Environment</span>
                  <h2 className="section-title">Calm Dentistry Shaped Around Patient Clarity.</h2>
                  <p className="section-lead">
                    Located in Kalindipuram, Prayagraj, {CLINIC.name} provides an approachable, calm clinical setting
                    where patients receive clear guidance and unhurried dental consultations.
                  </p>

                  <div className="care-pillars-list">
                    <div className="care-pillar-row">
                      <div className="care-pillar-num tabular-nums">01</div>
                      <div>
                        <h3 className="care-pillar-title">Unhurried Clinical Explanations</h3>
                        <p className="care-pillar-desc">
                          Findings and suitable treatment pathways are explained plainly before any procedure begins.
                        </p>
                      </div>
                    </div>
                    <div className="care-pillar-row">
                      <div className="care-pillar-num tabular-nums">02</div>
                      <div>
                        <h3 className="care-pillar-title">Gentle, Comfort-First Pace</h3>
                        <p className="care-pillar-desc">
                          Every appointment is paced around your comfort in a serene, thoughtfully prepared dental
                          space.
                        </p>
                      </div>
                    </div>
                    <div className="care-pillar-row">
                      <div className="care-pillar-num tabular-nums">03</div>
                      <div>
                        <h3 className="care-pillar-title">Evening &amp; Sunday Availability</h3>
                        <p className="care-pillar-desc">
                          Convenient Kalindipuram hours Monday–Saturday until 9:00 PM and Sunday mornings.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div className="hero-cta-row" style={{ marginBottom: 0 }}>
                    <button type="button" className="btn btn-primary" onClick={() => navigateTo('about')}>
                      About The Clinic
                    </button>
                    <button type="button" className="btn btn-outline" onClick={() => navigateTo('doctor')}>
                      Doctor Profile
                    </button>
                  </div>
                </div>

                <div className="studio-layered-frame">
                  <img src={SUITE_IMG} alt="Sunlit dental care suite at Dr. Gupta's Dental Clinic" />
                  <div className="studio-caption-overlay">
                    <div>
                      <div className="studio-caption-title">{CLINIC.name}</div>
                      <div className="studio-caption-sub">Haaji Aftab Market · Near Reliance Smart Point, Kalindipuram</div>
                    </div>
                    <span className="studio-caption-mark" aria-hidden="true">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                      </svg>
                    </span>
                  </div>
                </div>
              </div>
            </section>

            <SectionWave topBg="var(--bg-pastel-wash)" fillColor="var(--bg-primary)" flipped />

            {/* 3. Layered Editorial Treatments Showcase */}
            <section className="section section-soft">
              <div
                className="ambient-orb ambient-orb-champagne"
                style={{ top: '8%', right: '-120px' }}
                aria-hidden="true"
              />
              <div className="container">
                <div className="section-header-row">
                  <div>
                    <span className="eyebrow">Clinical Care &amp; Treatments</span>
                    <h2 className="section-title">Restorative, Orthodontic, And Aesthetic Solutions.</h2>
                    <p className="section-lead">
                      Every care pathway starts with an attentive consultation so you understand each option clearly
                      before treatment begins.
                    </p>
                  </div>
                  <button type="button" className="btn btn-outline" onClick={() => navigateTo('treatments')}>
                    View All Treatments
                  </button>
                </div>

                <div className="treatments-editorial-stream">
                  <div className="treatment-spotlight-pair">
                    {TREATMENTS.slice(0, 2).map((item) => (
                      <article key={item.slug} className="treatment-spotlight-item">
                        <a
                          href={`#${item.slug}`}
                          className="treatment-soft-media"
                          onClick={(e) => {
                            e.preventDefault();
                            setModalTreatment(item);
                          }}
                        >
                          <img src={item.imageSrc} alt={item.title} />
                          <span className="treatment-emblem-chip">
                            <TreatmentEmblem kind={item.emblemKey} />
                          </span>
                        </a>
                        <div>
                          <div className="treatment-card-meta">{item.category}</div>
                          <h3 className="treatment-card-title">
                            <a
                              href={`#${item.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                setModalTreatment(item);
                              }}
                            >
                              {item.title}
                            </a>
                          </h3>
                          <p className="treatment-card-desc">{item.shortDesc}</p>
                          <div className="treatment-card-actions">
                            <button
                              type="button"
                              className="btn-ghost treatment-index-link"
                              onClick={() => setModalTreatment(item)}
                            >
                              Treatment Details &rarr;
                            </button>
                            <button
                              type="button"
                              className="btn-ghost treatment-enquire-link"
                              onClick={() => navigateTo('contact', item.title)}
                            >
                              Enquire
                            </button>
                          </div>
                        </div>
                      </article>
                    ))}
                  </div>

                  <div className="treatment-secondary-row">
                    {TREATMENTS.slice(2, 6).map((item) => (
                      <article key={item.slug} className="treatment-secondary-item">
                        <a
                          href={`#${item.slug}`}
                          className="treatment-soft-media"
                          onClick={(e) => {
                            e.preventDefault();
                            setModalTreatment(item);
                          }}
                        >
                          <img src={item.imageSrc} alt={item.title} />
                          <span className="treatment-emblem-chip">
                            <TreatmentEmblem kind={item.emblemKey} />
                          </span>
                        </a>
                        <div>
                          <div className="treatment-card-meta">{item.category}</div>
                          <h3 className="treatment-card-title">
                            <a
                              href={`#${item.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                setModalTreatment(item);
                              }}
                            >
                              {item.title}
                            </a>
                          </h3>
                          <p className="treatment-card-desc">{item.shortDesc}</p>
                          <div className="treatment-card-actions">
                            <button
                              type="button"
                              className="btn-ghost treatment-index-link"
                              onClick={() => setModalTreatment(item)}
                            >
                              Treatment Details &rarr;
                            </button>
                            <button
                              type="button"
                              className="btn-ghost treatment-enquire-link"
                              onClick={() => navigateTo('contact', item.title)}
                            >
                              Enquire
                            </button>
                          </div>
                        </div>
                      </article>
                    ))}
                  </div>
                </div>
              </div>
            </section>

            {/* 4. Dedicated 3D Porcelain Molar & Practice Philosophy */}
            <section className="section">
              <div
                className="ambient-orb ambient-orb-blue"
                style={{ bottom: '-80px', left: '-100px' }}
                aria-hidden="true"
              />
              <div className="container editorial-split">
                <InteractiveTooth3D />
                <div className="editorial-copy">
                  <span className="eyebrow">Patient-Centered Philosophy</span>
                  <h2 className="section-title">Precision Care Guided By Trust And Transparency.</h2>
                  <p>
                    Good dentistry is built on trust, clear communication, and respect for every patient&apos;s comfort.
                    Before any procedure begins, we take time to explain findings in plain language and review suitable
                    options together.
                  </p>
                  <div className="editorial-metrics-row">
                    <div>
                      <div className="metric-value tabular-nums">{CLINIC.rating} / 5.0</div>
                      <div className="metric-label">Verified Google Rating</div>
                    </div>
                    <div>
                      <div className="metric-value tabular-nums">{CLINIC.reviewsCount} Reviews</div>
                      <div className="metric-label">Feedback On Google Maps</div>
                    </div>
                  </div>
                  <div>
                    <button type="button" className="btn btn-outline" onClick={() => navigateTo('contact')}>
                      Schedule Consultation
                    </button>
                  </div>
                </div>
              </div>
            </section>

            {/* 5. Verified Google Reviews Band */}
            <section className="section section-soft">
              <div className="container">
                <div className="reviews-band">
                  <div>
                    <span className="eyebrow">Patient Feedback On Google</span>
                    <div className="reviews-score-row">
                      <span className="reviews-score-big tabular-nums">{CLINIC.rating}</span>
                      <span className="reviews-stars-lg">★★★★★</span>
                    </div>
                    <p className="section-lead" style={{ marginBottom: '1.75rem' }}>
                      Rated <strong className="tabular-nums">{CLINIC.rating} Stars</strong> across{' '}
                      <strong className="tabular-nums">{CLINIC.reviewsCount} Google Reviews</strong> from patients
                      visiting {CLINIC.name} in Kalindipuram, Prayagraj.
                    </p>
                    <a
                      href={CLINIC.googleProfileUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="btn btn-primary btn-lg"
                    >
                      Read Reviews On Google
                    </a>
                  </div>
                  <div className="reviews-photo-wrap">
                    <img src={CONSULTATION_IMG} alt="Dentist calmly explaining dental care options during a consultation" />
                  </div>
                </div>
              </div>
            </section>

            {/* 6. Visit & Appointment Invitation */}
            <section className="section">
              <div className="container visit-band">
                <div>
                  <span className="eyebrow">Plan Your Visit</span>
                  <h2 className="section-title">Schedule An Appointment Enquiry In Kalindipuram.</h2>
                  <p className="section-lead">
                    Submit your preferred date and time to send an appointment enquiry to our reception desk. Our team
                    will reach out by phone or WhatsApp to confirm your visit slot.
                  </p>
                  <div className="hero-cta-row" style={{ marginTop: '2rem', marginBottom: 0 }}>
                    <button type="button" className="btn btn-primary btn-lg" onClick={() => navigateTo('contact')}>
                      Request Appointment
                    </button>
                    <a href={waUrl} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-lg">
                      Enquire Via WhatsApp
                    </a>
                  </div>
                </div>

                <div className="visit-details-card">
                  <div className="visit-card-media">
                    <img src={RECEPTION_IMG} alt="Welcoming reception desk at Dr. Gupta's Dental Clinic" />
                  </div>
                  <div className="visit-card-body">
                    <div className="visit-detail-item">
                      <div className="visit-detail-label">Clinic Address</div>
                      <div>{CLINIC.address}</div>
                    </div>
                    <div className="visit-detail-item">
                      <div className="visit-detail-label">Phone Number</div>
                      <div className="tabular-nums">
                        <a href={`tel:${CLINIC.telHref}`}>{CLINIC.phone}</a>
                      </div>
                    </div>
                    <div className="visit-detail-item">
                      <div className="visit-detail-label">Opening Hours</div>
                      <div className="tabular-nums">
                        Mon – Sat: 10:00 AM – 9:00 PM
                        <br />
                        Sunday: 10:00 AM – 2:00 PM
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'about' && (
          <>
            <section className="page-banner">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-90px', right: '-80px' }} aria-hidden="true" />
              <div className="container">
                <span className="eyebrow">About The Clinic</span>
                <h1 className="page-banner-title">Thoughtful Oral Care In A Calm, Welcoming Setting.</h1>
                <p className="section-lead">
                  Located in Kalindipuram, Prayagraj, {CLINIC.name} provides an approachable, calm clinical setting
                  where patients receive clear guidance and unhurried dental consultations.
                </p>
              </div>
            </section>
            <SectionWave topBg="var(--bg-secondary)" fillColor="var(--bg-primary)" />
            <section className="section">
              <div
                className="ambient-orb ambient-orb-champagne"
                style={{ top: '10%', left: '-110px' }}
                aria-hidden="true"
              />
              <div className="container editorial-split">
                <div className="studio-layered-frame">
                  <img src={SUITE_IMG} alt="Calm sunlit dental care atmosphere" />
                  <div className="studio-caption-overlay">
                    <div>
                      <div className="studio-caption-title">Patient-First Environment</div>
                      <div className="studio-caption-sub">Kalindipuram · Prayagraj, Uttar Pradesh</div>
                    </div>
                    <span className="studio-caption-mark" aria-hidden="true">
                      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M9 12l2 2 4-4" />
                      </svg>
                    </span>
                  </div>
                </div>
                <div className="editorial-copy">
                  <span className="eyebrow">Our Philosophy</span>
                  <h2 className="section-title">Clear Explanations Before Every Step.</h2>
                  <p>
                    Good dentistry is built on trust, clear communication, and respect for every patient&apos;s comfort.
                    Before any procedure begins, we take time to explain findings in plain language and review suitable
                    options together.
                  </p>
                  <div className="hero-cta-row" style={{ marginTop: '1.5rem', marginBottom: 0 }}>
                    <button type="button" className="btn btn-primary" onClick={() => navigateTo('doctor')}>
                      View Doctor Profile
                    </button>
                    <button type="button" className="btn btn-outline" onClick={() => navigateTo('treatments')}>
                      Explore Treatments
                    </button>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'treatments' && (
          <>
            <section className="page-banner">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-90px', right: '-80px' }} aria-hidden="true" />
              <div className="container">
                <span className="eyebrow">Dental Treatments</span>
                <h1 className="page-banner-title">Restorative, Orthodontic, And Aesthetic Dental Care.</h1>
                <p className="section-lead">
                  Every treatment pathway begins with an in-clinic dental examination to determine suitability and review
                  care steps tailored to your oral health.
                </p>
              </div>
            </section>
            <SectionWave topBg="var(--bg-secondary)" fillColor="var(--bg-primary)" />
            <section className="section">
              <div className="container">
                <div className="treatments-filter-bar" role="tablist">
                  <button
                    type="button"
                    className={`filter-tab ${treatmentFilter === 'all' ? 'is-active' : ''}`}
                    onClick={() => setTreatmentFilter('all')}
                  >
                    All Treatments
                  </button>
                  {treatmentCategories.map((cat) => (
                    <button
                      key={cat}
                      type="button"
                      className={`filter-tab ${treatmentFilter === cat ? 'is-active' : ''}`}
                      onClick={() => setTreatmentFilter(cat)}
                    >
                      {cat}
                    </button>
                  ))}
                </div>

                <div className="treatments-showcase">
                  {filteredTreatments.map((item) => {
                    const isOpen = !!expandedTreatment[item.slug];
                    return (
                      <article key={item.slug} className="treatment-article">
                        <div className="treatment-visual-box">
                          <img src={item.imageSrc} alt={item.title} />
                          <span className="treatment-emblem-chip">
                            <TreatmentEmblem kind={item.emblemKey} />
                          </span>
                        </div>
                        <div className="treatment-article-content">
                          <div className="treatment-meta-line">{item.category}</div>
                          <h2 className="treatment-article-title">{item.title}</h2>
                          <p className="treatment-short">{item.shortDesc}</p>
                          {isOpen && (
                            <div className="treatment-details-panel">
                              <p>{item.detailedDesc}</p>
                            </div>
                          )}
                          <div className="treatment-actions">
                            <button
                              type="button"
                              className="btn btn-outline"
                              onClick={() =>
                                setExpandedTreatment((prev) => ({ ...prev, [item.slug]: !prev[item.slug] }))
                              }
                            >
                              {isOpen ? 'Show Less' : 'Learn More'}
                            </button>
                            <button
                              type="button"
                              className="btn btn-outline"
                              onClick={() => setModalTreatment(item)}
                            >
                              Quick View
                            </button>
                            <button
                              type="button"
                              className="btn btn-primary"
                              onClick={() => navigateTo('contact', item.title)}
                            >
                              Request Consultation
                            </button>
                          </div>
                        </div>
                      </article>
                    );
                  })}
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'doctor' && (
          <>
            <section className="page-banner">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-90px', right: '-80px' }} aria-hidden="true" />
              <div className="container">
                <span className="eyebrow">Dentist Profile</span>
                <h1 className="page-banner-title">Dr. Gupta</h1>
                <p className="section-lead">{CLINIC.name} — Kalindipuram, Prayagraj</p>
              </div>
            </section>
            <SectionWave topBg="var(--bg-secondary)" fillColor="var(--bg-primary)" />
            <section className="section">
              <div
                className="ambient-orb ambient-orb-champagne"
                style={{ bottom: '-100px', left: '-120px' }}
                aria-hidden="true"
              />
              <div className="container doctor-profile-grid">
                <div className="doctor-portrait-frame has-photo">
                  <img src={DOCTOR_PORTRAIT_IMG} alt={`Dr. Gupta — ${CLINIC.name}`} />
                </div>
                <div>
                  <span className="eyebrow">Clinical Practice</span>
                  <h2 className="section-title">Dedicated To Attentive, Patient-First Care.</h2>
                  <p className="section-lead" style={{ marginBottom: '1.5rem' }}>
                    Dr. Gupta&apos;s Dental Clinic serves patients in Kalindipuram, Prayagraj with a calm, attentive, and
                    transparent approach to oral health. Every consultation begins with listening carefully to your
                    concerns and walking you through suitable care options at a comfortable pace.
                  </p>
                  <div className="doctor-info-list">
                    <div className="doctor-info-row">
                      <div className="doctor-info-label">Practice Name</div>
                      <div>{CLINIC.name}</div>
                    </div>
                    <div className="doctor-info-row">
                      <div className="doctor-info-label">Focus</div>
                      <div>Comprehensive Patient-Centered Dental Care</div>
                    </div>
                    <div className="doctor-info-row">
                      <div className="doctor-info-label">Location</div>
                      <div>{CLINIC.address}</div>
                    </div>
                    <div className="doctor-info-row">
                      <div className="doctor-info-label">Consultation Desk</div>
                      <div className="tabular-nums">
                        <a href={`tel:${CLINIC.telHref}`}>{CLINIC.phone}</a>
                      </div>
                    </div>
                  </div>
                  <div className="hero-cta-row" style={{ marginTop: '2rem', marginBottom: 0 }}>
                    <button type="button" className="btn btn-primary" onClick={() => navigateTo('contact')}>
                      Book A Consultation
                    </button>
                    <button type="button" className="btn btn-outline" onClick={() => navigateTo('treatments')}>
                      Explore Treatments
                    </button>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'gallery' && (
          <>
            <section className="page-banner">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-90px', right: '-80px' }} aria-hidden="true" />
              <div className="container">
                <span className="eyebrow">Clinic Gallery</span>
                <h1 className="page-banner-title">Clinical Care &amp; Restorative Craftsmanship.</h1>
                <p className="section-lead">
                  Explore consultation imagery and illustrative restorative studies. Additional clinic photographs can be
                  uploaded directly through the PHP Admin Panel.
                </p>
              </div>
            </section>
            <SectionWave topBg="var(--bg-secondary)" fillColor="var(--bg-primary)" />
            <section className="section">
              <div className="container">
                <div className="gallery-filter-bar" role="tablist">
                  <button
                    type="button"
                    className={`filter-tab ${galleryCategory === 'all' ? 'is-active' : ''}`}
                    onClick={() => setGalleryCategory('all')}
                  >
                    All
                  </button>
                  {galleryCategories.map((cat) => (
                    <button
                      key={cat}
                      type="button"
                      className={`filter-tab ${galleryCategory === cat ? 'is-active' : ''}`}
                      onClick={() => setGalleryCategory(cat)}
                    >
                      {cat}
                    </button>
                  ))}
                </div>

                <div className="gallery-grid">
                  {filteredGallery.map((item, idx) => (
                    <article key={item.id} className="gallery-card" onClick={() => setLightboxIndex(idx)}>
                      <div className="gallery-thumb">
                        <img src={item.imageSrc} alt={item.title} />
                      </div>
                      <div className="gallery-card-body">
                        <div className="gallery-card-meta">{item.category}</div>
                        <h2 className="gallery-card-title">{item.title}</h2>
                        <p className="gallery-card-caption">{item.caption}</p>
                      </div>
                    </article>
                  ))}
                </div>
              </div>
            </section>
            {activeLightboxItem && (
              <div className="lightbox-modal" onClick={() => setLightboxIndex(null)}>
                <div className="lightbox-content" onClick={(e) => e.stopPropagation()}>
                  <button
                    type="button"
                    className="lightbox-close"
                    onClick={() => setLightboxIndex(null)}
                    aria-label="Close preview"
                  >
                    &times;
                  </button>
                  <button
                    type="button"
                    className="lightbox-nav lightbox-prev"
                    onClick={() =>
                      setLightboxIndex((prev) =>
                        prev === null ? 0 : (prev - 1 + filteredGallery.length) % filteredGallery.length
                      )
                    }
                    aria-label="Previous image"
                  >
                    &lsaquo;
                  </button>
                  <button
                    type="button"
                    className="lightbox-nav lightbox-next"
                    onClick={() =>
                      setLightboxIndex((prev) => (prev === null ? 0 : (prev + 1) % filteredGallery.length))
                    }
                    aria-label="Next image"
                  >
                    &rsaquo;
                  </button>
                  <img src={activeLightboxItem.imageSrc} alt={activeLightboxItem.title} />
                  <p className="lightbox-caption">
                    {activeLightboxItem.title} — {activeLightboxItem.caption}
                  </p>
                </div>
              </div>
            )}
          </>
        )}

        {page === 'contact' && (
          <>
            <section className="page-banner">
              <div className="ambient-orb ambient-orb-blue" style={{ top: '-90px', right: '-80px' }} aria-hidden="true" />
              <div className="container">
                <span className="eyebrow">Contact &amp; Appointment</span>
                <h1 className="page-banner-title">Visit Our Kalindipuram Clinic Or Send An Enquiry.</h1>
                <p className="section-lead">
                  Submit your preferred date and time below to send an appointment enquiry to our reception desk. Our
                  team will reach out by phone or WhatsApp to confirm your visit slot.
                </p>
              </div>
            </section>
            <SectionWave topBg="var(--bg-secondary)" fillColor="var(--bg-primary)" />
            <section className="section">
              <div
                className="ambient-orb ambient-orb-champagne"
                style={{ bottom: '-80px', right: '-120px' }}
                aria-hidden="true"
              />
              <div className="container contact-layout">
                <div className="contact-panel">
                  <div className="contact-clinic-preview">
                    <img src={RECEPTION_IMG} alt="Reception and waiting lounge at Dr. Gupta's Dental Clinic" />
                  </div>
                  <span className="eyebrow">Clinic Information</span>
                  <h2 style={{ fontSize: '1.9rem', marginBottom: '1.5rem' }}>{CLINIC.name}</h2>
                  <div className="visit-detail-item">
                    <div className="visit-detail-label">Address</div>
                    <div>{CLINIC.address}</div>
                  </div>
                  <div className="visit-detail-item">
                    <div className="visit-detail-label">Phone Number</div>
                    <div className="tabular-nums">
                      <a href={`tel:${CLINIC.telHref}`} style={{ fontSize: '1.15rem', fontWeight: 600 }}>
                        {CLINIC.phone}
                      </a>
                    </div>
                  </div>
                  <div className="visit-detail-item">
                    <div className="visit-detail-label">Opening Hours</div>
                    <table className="hours-table">
                      <tbody>
                        {OPENING_HOURS.map((row) => (
                          <tr key={row.day}>
                            <td>{row.day}</td>
                            <td className="tabular-nums">{row.hours}</td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                  <div className="hero-cta-row" style={{ marginTop: '1.75rem', marginBottom: 0 }}>
                    <a
                      href={CLINIC.googleProfileUrl}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="btn btn-outline"
                    >
                      Get Directions
                    </a>
                    <a href={waUrl} target="_blank" rel="noopener noreferrer" className="btn btn-primary">
                      WhatsApp Enquiry
                    </a>
                  </div>
                </div>

                <div className="contact-panel">
                  <span className="eyebrow">Appointment Enquiry</span>
                  <h2 style={{ fontSize: '1.9rem', marginBottom: '0.75rem' }}>Request A Consultation Slot</h2>
                  <p style={{ fontSize: '0.92rem', color: 'var(--text-muted)', marginBottom: '1.5rem' }}>
                    Submitting this form registers an appointment request. Clinic staff will reach out to confirm your
                    time.
                  </p>
                  {formSuccess && <div className="alert alert-success">{formSuccess}</div>}
                  {formError && <div className="alert alert-error">{formError}</div>}

                  <form onSubmit={handleEnquirySubmit} className="form-grid" noValidate>
                    <div className="form-field">
                      <label className="form-label" htmlFor="p_name">
                        Patient Name *
                      </label>
                      <input
                        id="p_name"
                        className="form-input"
                        type="text"
                        required
                        value={patientName}
                        onChange={(e) => setPatientName(e.target.value)}
                        placeholder="Full name"
                      />
                    </div>
                    <div className="form-field">
                      <label className="form-label" htmlFor="p_phone">
                        Phone Number *
                      </label>
                      <input
                        id="p_phone"
                        className="form-input tabular-nums"
                        type="tel"
                        required
                        value={phone}
                        onChange={(e) => setPhone(e.target.value)}
                        placeholder="e.g. 085659 09989"
                      />
                    </div>
                    <div className="form-field">
                      <label className="form-label" htmlFor="p_date">
                        Preferred Date *
                      </label>
                      <input
                        id="p_date"
                        className="form-input tabular-nums"
                        type="date"
                        required
                        value={preferredDate}
                        onChange={(e) => setPreferredDate(e.target.value)}
                      />
                    </div>
                    <div className="form-field">
                      <label className="form-label" htmlFor="p_time">
                        Preferred Time *
                      </label>
                      <select
                        id="p_time"
                        className="form-select"
                        required
                        value={preferredTime}
                        onChange={(e) => setPreferredTime(e.target.value)}
                      >
                        <option value="">Select A Time Window</option>
                        <option value="10:00 AM – 12:00 PM">10:00 AM – 12:00 PM</option>
                        <option value="12:00 PM – 2:00 PM">12:00 PM – 2:00 PM</option>
                        <option value="2:00 PM – 5:00 PM">2:00 PM – 5:00 PM</option>
                        <option value="5:00 PM – 7:00 PM">5:00 PM – 7:00 PM</option>
                        <option value="7:00 PM – 9:00 PM">7:00 PM – 9:00 PM</option>
                      </select>
                    </div>
                    <div className="form-field form-field-full">
                      <label className="form-label" htmlFor="p_treatment">
                        Treatment / Reason For Visit *
                      </label>
                      <select
                        id="p_treatment"
                        className="form-select"
                        value={selectedTreatment}
                        onChange={(e) => setSelectedTreatment(e.target.value)}
                      >
                        <option value="General Dental Consultation">General Dental Consultation</option>
                        {TREATMENTS.map((t) => (
                          <option key={t.slug} value={t.title}>
                            {t.title}
                          </option>
                        ))}
                        <option value="Other Dental Enquiry">Other Dental Enquiry</option>
                      </select>
                    </div>
                    <div className="form-field form-field-full">
                      <label className="form-label" htmlFor="p_msg">
                        Optional Message
                      </label>
                      <textarea
                        id="p_msg"
                        className="form-textarea"
                        value={message}
                        onChange={(e) => setMessage(e.target.value)}
                        placeholder="Share any symptoms, preferred callback time, or questions (optional)"
                      />
                    </div>
                    <div className="form-field form-field-full">
                      <button type="submit" className="btn btn-primary btn-full">
                        Submit Appointment Enquiry
                      </button>
                    </div>
                  </form>
                </div>
              </div>

              <div className="container">
                <div className="map-frame-wrap">
                  <iframe
                    title="Google Map Location for Dr. Gupta's Dental Clinic, Kalindipuram, Prayagraj"
                    src={mapSrc}
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                    allowFullScreen
                  />
                </div>
              </div>
            </section>
          </>
        )}
      </main>

      {modalTreatment && (
        <div
          className="treatment-modal-backdrop"
          role="dialog"
          aria-modal="true"
          aria-labelledby="previewModalTitle"
          onClick={() => setModalTreatment(null)}
        >
          <div className="treatment-modal-card" onClick={(e) => e.stopPropagation()}>
            <div className="treatment-modal-media">
              <img src={modalTreatment.imageSrc} alt={modalTreatment.title} />
              <button
                type="button"
                className="treatment-modal-close"
                onClick={() => setModalTreatment(null)}
                aria-label="Close treatment details"
              >
                &times;
              </button>
              <div className="treatment-modal-header-overlay">
                <div>
                  <div className="treatment-modal-category">{modalTreatment.category}</div>
                  <h3 id="previewModalTitle">{modalTreatment.title}</h3>
                </div>
              </div>
            </div>
            <div className="treatment-modal-body">
              <p>{modalTreatment.detailedDesc}</p>
              <div className="treatment-modal-steps">
                <div className="treatment-modal-steps-label">What To Expect At Your Visit</div>
                <ul>
                  <li>In-clinic examination to evaluate teeth, gums, and clinical suitability.</li>
                  <li>Clear step-by-step discussion of care options and expected visit plan.</li>
                  <li>Gentle, unhurried care paced around patient comfort.</li>
                </ul>
              </div>
              <p className="treatment-modal-note">
                Specific clinical suitability and treatment plans are determined following an in-clinic oral examination
                at {CLINIC.name}.
              </p>
              <div className="treatment-modal-footer">
                <button type="button" className="btn btn-outline" onClick={() => setModalTreatment(null)}>
                  Close
                </button>
                <button
                  type="button"
                  className="btn btn-primary"
                  onClick={() => navigateTo('contact', modalTreatment.title)}
                >
                  Request Consultation
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      <footer className="site-footer">
        <div className="container">
          <div className="footer-grid">
            <div className="footer-brand-col">
              <a
                href="#home"
                className="brand-lockup footer-brand-link"
                onClick={(e) => {
                  e.preventDefault();
                  navigateTo('home');
                }}
              >
                <BrandLockup />
              </a>
              <p className="footer-address">{CLINIC.address}</p>
              <div className="footer-rating-note">
                <span className="rating-stars">★★★★★</span>
                <span className="tabular-nums">
                  {CLINIC.rating} · {CLINIC.reviewsCount} Google Reviews
                </span>
              </div>
            </div>

            <div className="footer-col">
              <h2 className="footer-heading">Navigation</h2>
              <ul className="footer-links">
                {(['home', 'about', 'treatments', 'doctor', 'gallery', 'contact'] as PageKey[]).map((key) => (
                  <li key={key}>
                    <a
                      href={`#${key}`}
                      onClick={(e) => {
                        e.preventDefault();
                        navigateTo(key);
                      }}
                    >
                      {key === 'contact' ? 'Contact & Appointment' : key.charAt(0).toUpperCase() + key.slice(1)}
                    </a>
                  </li>
                ))}
              </ul>
            </div>

            <div className="footer-col">
              <h2 className="footer-heading">Opening Hours</h2>
              <ul className="footer-hours-list">
                {OPENING_HOURS.map((row) => (
                  <li key={row.day}>
                    <span>{row.day}</span>
                    <span className="tabular-nums">{row.hours}</span>
                  </li>
                ))}
              </ul>
            </div>

            <div className="footer-col">
              <h2 className="footer-heading">Visit &amp; Connect</h2>
              <ul className="footer-links">
                <li>
                  <a href={`tel:${CLINIC.telHref}`} className="tabular-nums">
                    Phone: {CLINIC.phone}
                  </a>
                </li>
                <li>
                  <a href={waUrl} target="_blank" rel="noopener noreferrer">
                    WhatsApp Enquiry
                  </a>
                </li>
                <li>
                  <a href={CLINIC.googleProfileUrl} target="_blank" rel="noopener noreferrer">
                    Google Business &amp; Directions
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <div className="footer-bottom">
            <p>
              &copy; {new Date().getFullYear()} {CLINIC.name}, Kalindipuram, Prayagraj. All Rights Reserved.
            </p>
            <p className="footer-note">Appointment Enquiries Submitted Online Are Confirmed By Clinic Staff.</p>
          </div>
        </div>
      </footer>

      <a
        href={waUrl}
        className="whatsapp-float"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Enquire via WhatsApp on +91 8565909989"
      >
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91C2.13 13.66 2.59 15.36 3.45 16.86L2.05 22L7.3 20.62C8.75 21.41 10.38 21.83 12.04 21.83C17.5 21.83 21.95 17.38 21.95 11.92C21.95 9.27 20.92 6.78 19.05 4.91C17.18 3.03 14.69 2 12.04 2ZM17.87 16.12C17.63 16.8 16.45 17.42 15.89 17.5C15.39 17.58 14.75 17.61 14.05 17.39C13.62 17.25 13.07 17.07 12.37 16.77C9.42 15.5 7.49 12.53 7.34 12.33C7.2 12.13 6.14 10.73 6.14 9.28C6.14 7.83 6.9 7.12 7.17 6.82C7.44 6.53 7.76 6.45 7.96 6.45C8.16 6.45 8.36 6.46 8.53 6.47C8.71 6.48 8.96 6.4 9.21 6.99C9.46 7.59 10.06 9.04 10.13 9.19C10.21 9.34 10.26 9.52 10.16 9.72C10.06 9.92 10.01 10.04 9.86 10.22C9.71 10.39 9.55 10.61 9.41 10.74C9.26 10.89 9.11 11.05 9.28 11.35C9.46 11.65 10.06 12.64 10.96 13.44C12.11 14.47 13.08 14.79 13.38 14.94C13.68 15.09 13.85 15.06 14.03 14.86C14.21 14.66 14.78 13.99 14.98 13.69C15.18 13.39 15.38 13.44 15.66 13.54C15.94 13.64 17.41 14.37 17.71 14.52C18.01 14.67 18.21 14.74 18.28 14.87C18.36 15 18.36 15.62 17.87 16.12Z" />
        </svg>
        <span className="whatsapp-label">WhatsApp</span>
      </a>
    </div>
  );
}
