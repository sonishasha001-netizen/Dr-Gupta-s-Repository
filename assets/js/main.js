/**
 * Dr. Gupta's Dental Clinic — Frontend Interactions, Parallax, Quick-View Modal & 3D Anatomical Molar
 * Pure Vanilla JavaScript + Optional Three.js CDN with Graceful Fallback
 */

(function () {
    'use strict';

    var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ----------------------------------------------------------------------
    // 1. Soft Deep Navy / Daylight Mist Theme Toggle
    // ----------------------------------------------------------------------
    var themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            var current = document.documentElement.getAttribute('data-theme') || 'navy';
            var next = current === 'navy' ? 'light' : 'navy';
            document.documentElement.setAttribute('data-theme', next);
            try {
                localStorage.setItem('dgdc_theme_v3', next);
            } catch (e) {}
        });
    }

    // ----------------------------------------------------------------------
    // 2. Sticky Header Shadow & Subtle Scroll Parallax
    // ----------------------------------------------------------------------
    var siteHeader = document.getElementById('siteHeader');
    var parallaxEls = document.querySelectorAll('[data-parallax]');

    var onScroll = function () {
        var y = window.scrollY || 0;
        if (siteHeader) {
            siteHeader.classList.toggle('is-scrolled', y > 18);
        }
        if (!prefersReducedMotion && parallaxEls.length > 0) {
            parallaxEls.forEach(function (el) {
                var speed = parseFloat(el.getAttribute('data-parallax') || '0.08');
                el.style.transform = 'translate3d(0, ' + (y * speed).toFixed(1) + 'px, 0)';
            });
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // ----------------------------------------------------------------------
    // 3. Mobile Navigation Drawer
    // ----------------------------------------------------------------------
    var mobileMenuBtn = document.getElementById('mobileMenuBtn');
    var mobileDrawer = document.getElementById('mobileDrawer');

    if (mobileMenuBtn && mobileDrawer) {
        var setDrawer = function (open) {
            mobileDrawer.classList.toggle('is-open', open);
            mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        };

        mobileMenuBtn.addEventListener('click', function () {
            setDrawer(true);
        });

        mobileDrawer.querySelectorAll('[data-close-drawer]').forEach(function (el) {
            el.addEventListener('click', function () {
                setDrawer(false);
            });
        });

        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && mobileDrawer.classList.contains('is-open')) {
                setDrawer(false);
            }
        });
    }

    // ----------------------------------------------------------------------
    // 4. Scroll Reveal Observer
    // ----------------------------------------------------------------------
    var revealEls = document.querySelectorAll('[data-reveal]');
    if (revealEls.length > 0) {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            revealEls.forEach(function (el) {
                el.classList.add('is-visible');
            });
        } else {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });

            revealEls.forEach(function (el) {
                observer.observe(el);
            });
        }
    }

    // ----------------------------------------------------------------------
    // 5. Treatments Page — Expandable Panels & Category Filtering
    // ----------------------------------------------------------------------
    document.querySelectorAll('[data-toggle-treatment]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-toggle-treatment');
            var panel = document.getElementById(targetId);
            if (!panel) return;
            var isHidden = panel.hasAttribute('hidden');
            if (isHidden) {
                panel.removeAttribute('hidden');
                btn.setAttribute('aria-expanded', 'true');
                btn.textContent = 'Show Less';
            } else {
                panel.setAttribute('hidden', '');
                btn.setAttribute('aria-expanded', 'false');
                btn.textContent = 'Learn More';
            }
        });
    });

    var treatmentFilterTabs = document.querySelectorAll('[data-treatment-filter]');
    var treatmentCards = document.querySelectorAll('[data-treatment-card]');
    if (treatmentFilterTabs.length > 0 && treatmentCards.length > 0) {
        treatmentFilterTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var cat = tab.getAttribute('data-treatment-filter');
                treatmentFilterTabs.forEach(function (t) {
                    t.classList.toggle('is-active', t === tab);
                });
                treatmentCards.forEach(function (card) {
                    var cardCat = card.getAttribute('data-category');
                    card.style.display = (cat === 'all' || cardCat === cat) ? '' : 'none';
                });
            });
        });
    }

    // ----------------------------------------------------------------------
    // 6. Treatment Quick-View Modal
    // ----------------------------------------------------------------------
    var tModal = document.getElementById('treatmentQuickModal');
    if (tModal) {
        var tmImg = document.getElementById('tmImage');
        var tmCategory = document.getElementById('tmCategory');
        var tmTitle = document.getElementById('tmTitle');
        var tmDesc = document.getElementById('tmDescription');
        var tmCta = document.getElementById('tmConsultLink');
        var tmCloseBtns = tModal.querySelectorAll('[data-close-treatment-modal]');

        var closeTreatmentModal = function () {
            tModal.setAttribute('hidden', '');
            document.body.style.overflow = '';
        };

        document.querySelectorAll('[data-open-treatment-modal]').forEach(function (trigger) {
            trigger.addEventListener('click', function (ev) {
                ev.preventDefault();
                var raw = trigger.getAttribute('data-treatment-json');
                if (!raw) return;
                try {
                    var data = JSON.parse(raw);
                    if (tmImg) {
                        tmImg.src = data.image || 'assets/images/clinic-suite.jpg';
                        tmImg.alt = data.title || 'Dental Treatment';
                    }
                    if (tmCategory) tmCategory.textContent = data.category || 'Clinical Care';
                    if (tmTitle) tmTitle.textContent = data.title || '';
                    if (tmDesc) tmDesc.textContent = data.detailed || data.short || '';
                    if (tmCta && data.title) {
                        tmCta.href = 'contact.php?treatment=' + encodeURIComponent(data.title) + '#book';
                    }
                    tModal.removeAttribute('hidden');
                    document.body.style.overflow = 'hidden';
                } catch (e) {}
            });
        });

        tmCloseBtns.forEach(function (btn) {
            btn.addEventListener('click', closeTreatmentModal);
        });

        tModal.addEventListener('click', function (ev) {
            if (ev.target === tModal) {
                closeTreatmentModal();
            }
        });

        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape' && !tModal.hasAttribute('hidden')) {
                closeTreatmentModal();
            }
        });
    }

    // ----------------------------------------------------------------------
    // 7. Gallery Page — Category Filters & Accessible Prev/Next Lightbox
    // ----------------------------------------------------------------------
    var filterTabs = document.querySelectorAll('[data-gallery-filter]');
    var galleryCards = Array.prototype.slice.call(document.querySelectorAll('[data-gallery-card]'));

    if (filterTabs.length > 0 && galleryCards.length > 0) {
        filterTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var cat = tab.getAttribute('data-gallery-filter');
                filterTabs.forEach(function (t) {
                    t.classList.toggle('is-active', t === tab);
                });
                galleryCards.forEach(function (card) {
                    var cardCat = card.getAttribute('data-category');
                    card.style.display = (cat === 'all' || cardCat === cat) ? '' : 'none';
                });
            });
        });
    }

    var lightbox = document.getElementById('galleryLightbox');
    if (lightbox && galleryCards.length > 0) {
        var lbImg = document.getElementById('lightboxImage');
        var lbCaption = document.getElementById('lightboxCaption');
        var lbClose = document.getElementById('lightboxClose');
        var lbPrev = document.getElementById('lightboxPrev');
        var lbNext = document.getElementById('lightboxNext');
        var currentIndex = 0;

        var getVisibleCards = function () {
            return galleryCards.filter(function (c) {
                return c.style.display !== 'none';
            });
        };

        var showLightboxAt = function (idx) {
            var visible = getVisibleCards();
            if (!visible.length) return;
            currentIndex = (idx + visible.length) % visible.length;
            var card = visible[currentIndex];
            var src = card.getAttribute('data-src');
            var title = card.getAttribute('data-title') || '';
            var caption = card.getAttribute('data-caption') || '';
            if (lbImg && src) {
                lbImg.src = src;
                lbImg.alt = title;
            }
            if (lbCaption) {
                lbCaption.textContent = caption ? title + ' — ' + caption : title;
            }
            lightbox.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
        };

        var closeLightbox = function () {
            lightbox.setAttribute('hidden', '');
            document.body.style.overflow = '';
        };

        galleryCards.forEach(function (card) {
            var openCard = function () {
                var visible = getVisibleCards();
                var idx = visible.indexOf(card);
                showLightboxAt(idx >= 0 ? idx : 0);
            };
            card.addEventListener('click', openCard);
            card.addEventListener('keydown', function (ev) {
                if (ev.key === 'Enter' || ev.key === ' ') {
                    ev.preventDefault();
                    openCard();
                }
            });
        });

        if (lbPrev) {
            lbPrev.addEventListener('click', function (ev) {
                ev.stopPropagation();
                showLightboxAt(currentIndex - 1);
            });
        }

        if (lbNext) {
            lbNext.addEventListener('click', function (ev) {
                ev.stopPropagation();
                showLightboxAt(currentIndex + 1);
            });
        }

        if (lbClose) {
            lbClose.addEventListener('click', closeLightbox);
        }

        lightbox.addEventListener('click', function (ev) {
            if (ev.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (ev) {
            if (lightbox.hasAttribute('hidden')) return;
            if (ev.key === 'Escape') closeLightbox();
            if (ev.key === 'ArrowLeft') showLightboxAt(currentIndex - 1);
            if (ev.key === 'ArrowRight') showLightboxAt(currentIndex + 1);
        });
    }

    // ----------------------------------------------------------------------
    // 8. Interactive Three.js 3D Multi-Root Porcelain Molar (Studio Lighting + Drag-to-Orbit)
    // ----------------------------------------------------------------------
    var canvas = document.getElementById('toothCanvas');
    var fallbackSvg = document.getElementById('toothFallbackSvg');

    function initTooth3D() {
        if (!canvas || typeof window.THREE === 'undefined') {
            return;
        }

        var THREE = window.THREE;
        var renderer;
        try {
            renderer = new THREE.WebGLRenderer({
                canvas: canvas,
                antialias: true,
                alpha: true,
                powerPreference: 'high-performance'
            });
        } catch (err) {
            return;
        }

        if (fallbackSvg) {
            fallbackSvg.style.display = 'none';
        }

        var container = canvas.parentElement;
        var width = container.clientWidth || 440;
        var height = container.clientHeight || 440;
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.setSize(width, height, false);
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.12;

        var scene = new THREE.Scene();
        var camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 100);
        camera.position.set(0.2, 0.45, 6.7);
        camera.lookAt(0, -0.05, 0);

        // Luminous warm porcelain + sapphire blue & soft cyan studio lighting
        scene.add(new THREE.HemisphereLight(0xeef8ff, 0x0b1d36, 1.15));

        var keyLight = new THREE.DirectionalLight(0xfff9f0, 2.2);
        keyLight.position.set(4.5, 6.5, 5.2);
        scene.add(keyLight);

        var skyRim = new THREE.DirectionalLight(0x38bdf8, 1.55);
        skyRim.position.set(-4.8, 2.8, -3.5);
        scene.add(skyRim);

        var tealFill = new THREE.PointLight(0x14b8a6, 1.35, 16);
        tealFill.position.set(3.2, -2.2, 2.5);
        scene.add(tealFill);

        var toothRig = new THREE.Group();
        var toothGroup = new THREE.Group();
        toothGroup.scale.setScalar(1.02);
        toothGroup.position.y = 0.15;
        toothRig.add(toothGroup);
        scene.add(toothRig);

        var enamelMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xfffdf9,
            roughness: 0.11,
            metalness: 0.02,
            clearcoat: 1.0,
            clearcoatRoughness: 0.07,
            ior: 1.55,
            reflectivity: 0.92
        });

        var collarMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xf7efe0,
            roughness: 0.24,
            metalness: 0.02,
            clearcoat: 0.55,
            clearcoatRoughness: 0.18
        });

        var rootMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xf1e7d5,
            roughness: 0.34,
            metalness: 0.03,
            clearcoat: 0.3,
            clearcoatRoughness: 0.28
        });

        // Sculpted 4-cusp occlusal crown
        var crownGeo = new THREE.SphereGeometry(1.16, 72, 54);
        var pos = crownGeo.attributes.position;
        var v = new THREE.Vector3();
        for (var i = 0; i < pos.count; i++) {
            v.fromBufferAttribute(pos, i);
            var nx = v.x;
            var ny = v.y;
            var nz = v.z;

            if (ny > 0) {
                var rHoriz = Math.sqrt(nx * nx + nz * nz);
                var angle = Math.atan2(nz, nx);
                var cuspBoost = 0.2 * Math.pow(Math.cos(2 * angle), 2) * Math.min(1, rHoriz);
                var fossaDip = -0.25 * Math.exp(-(rHoriz * rHoriz) * 2.5);
                ny = ny * 0.8 + cuspBoost + fossaDip;
            } else {
                var taper = 1.0 - Math.abs(ny) * 0.24;
                nx *= taper;
                nz *= taper;
                ny *= 0.9;
            }

            pos.setXYZ(i, nx * 1.05, ny + 0.52, nz * 0.95);
        }
        crownGeo.computeVertexNormals();
        toothGroup.add(new THREE.Mesh(crownGeo, enamelMaterial));

        // Cervical enamel-cementum junction collar
        var collarPts = [
            new THREE.Vector2(0.01, -0.22),
            new THREE.Vector2(0.62, -0.18),
            new THREE.Vector2(0.84, 0),
            new THREE.Vector2(0.8, 0.14),
            new THREE.Vector2(0.01, 0.14)
        ];
        var collarMesh = new THREE.Mesh(new THREE.LatheGeometry(collarPts, 48), collarMaterial);
        collarMesh.scale.set(1.03, 1, 0.92);
        collarMesh.position.y = -0.08;
        toothGroup.add(collarMesh);

        // Three curved anatomical molar roots (mesiobuccal, distobuccal, palatal)
        var rootSpecs = [
            { start: new THREE.Vector3(-0.36, -0.05, 0.24), mid: new THREE.Vector3(-0.46, -0.78, 0.28), end: new THREE.Vector3(-0.34, -1.52, 0.18), rTop: 0.33 },
            { start: new THREE.Vector3(0.36, -0.05, 0.24), mid: new THREE.Vector3(0.46, -0.78, 0.28), end: new THREE.Vector3(0.32, -1.52, 0.18), rTop: 0.33 },
            { start: new THREE.Vector3(0, -0.05, -0.32), mid: new THREE.Vector3(0.02, -0.82, -0.44), end: new THREE.Vector3(0, -1.58, -0.28), rTop: 0.36 }
        ];

        rootSpecs.forEach(function (spec) {
            var curve = new THREE.CatmullRomCurve3([spec.start, spec.mid, spec.end]);
            var tubeGeo = new THREE.TubeGeometry(curve, 26, spec.rTop, 20, false);
            var tPos = tubeGeo.attributes.position;
            var pVec = new THREE.Vector3();
            var cVec = new THREE.Vector3();
            for (var k = 0; k < tPos.count; k++) {
                var ty = tPos.getY(k);
                var frac = Math.min(1, Math.max(0, -ty / 1.6));
                curve.getPointAt(frac, cVec);
                pVec.set(tPos.getX(k) - cVec.x, tPos.getY(k) - cVec.y, tPos.getZ(k) - cVec.z);
                var scale = Math.max(0.14, 1 - Math.pow(frac, 1.15) * 0.86);
                tPos.setXYZ(k, cVec.x + pVec.x * scale, cVec.y + pVec.y * scale, cVec.z + pVec.z * scale);
            }
            tubeGeo.computeVertexNormals();
            toothGroup.add(new THREE.Mesh(tubeGeo, rootMaterial));

            var tipMesh = new THREE.Mesh(new THREE.SphereGeometry(spec.rTop * 0.15, 16, 12), rootMaterial);
            tipMesh.position.copy(spec.end);
            toothGroup.add(tipMesh);
        });

        // Subtle sapphire-blue & teal orbital rings
        var orbitGroup = new THREE.Group();
        toothRig.add(orbitGroup);

        var ring1 = new THREE.Mesh(
            new THREE.TorusGeometry(2.02, 0.02, 18, 120),
            new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.25, metalness: 0.55, transparent: true, opacity: 0.72 })
        );
        ring1.rotation.set(Math.PI * 0.42, 0.26, 0.18);
        orbitGroup.add(ring1);

        var ring2 = new THREE.Mesh(
            new THREE.TorusGeometry(2.32, 0.014, 14, 120),
            new THREE.MeshStandardMaterial({ color: 0x14b8a6, roughness: 0.28, metalness: 0.48, transparent: true, opacity: 0.62 })
        );
        ring2.rotation.set(-Math.PI * 0.36, -0.34, 0.42);
        orbitGroup.add(ring2);

        var ring3 = new THREE.Mesh(
            new THREE.TorusGeometry(2.58, 0.011, 14, 120),
            new THREE.MeshStandardMaterial({ color: 0x93c5fd, roughness: 0.3, metalness: 0.45, transparent: true, opacity: 0.44 })
        );
        ring3.rotation.set(Math.PI * 0.22, 0.48, -0.25);
        orbitGroup.add(ring3);

        var beadGeo = new THREE.SphereGeometry(0.06, 16, 16);
        var beadCyan = new THREE.MeshStandardMaterial({ color: 0x5eead4, emissive: 0x14b8a6, emissiveIntensity: 0.65, roughness: 0.15 });
        var bead1 = new THREE.Mesh(beadGeo, beadCyan);
        bead1.position.set(2.02, 0, 0);
        ring1.add(bead1);
        var bead2 = new THREE.Mesh(beadGeo, beadCyan);
        bead2.position.set(-2.32, 0, 0);
        ring2.add(bead2);

        // Soft pedestal halo disc beneath roots
        var pedestal = new THREE.Mesh(
            new THREE.RingGeometry(0.75, 1.35, 64),
            new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.18, side: THREE.DoubleSide })
        );
        pedestal.rotation.x = -Math.PI / 2;
        pedestal.position.y = -1.85;
        scene.add(pedestal);

        // Interactive pointer drag-to-orbit + hover parallax
        var isDragging = false;
        var prevX = 0;
        var prevY = 0;
        var dragYaw = 0;
        var dragPitch = 0;
        var hoverX = 0;
        var hoverY = 0;

        container.addEventListener('pointerdown', function (ev) {
            isDragging = true;
            prevX = ev.clientX;
            prevY = ev.clientY;
        });

        window.addEventListener('pointerup', function () {
            isDragging = false;
        });

        container.addEventListener('pointermove', function (ev) {
            var rect = container.getBoundingClientRect();
            hoverX = ((ev.clientX - rect.left) / rect.width - 0.5) * 0.55;
            hoverY = ((ev.clientY - rect.top) / rect.height - 0.5) * 0.35;
            if (isDragging) {
                var dx = ev.clientX - prevX;
                var dy = ev.clientY - prevY;
                dragYaw += dx * 0.011;
                dragPitch = Math.max(-0.55, Math.min(0.55, dragPitch + dy * 0.008));
                prevX = ev.clientX;
                prevY = ev.clientY;
            }
        });

        container.addEventListener('pointerleave', function () {
            hoverX = 0;
            hoverY = 0;
        });

        window.addEventListener('resize', function () {
            var w = container.clientWidth || 440;
            var h = container.clientHeight || 440;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h, false);
        });

        var clock = new THREE.Clock();
        function animate() {
            var t = clock.getElapsedTime();
            if (!prefersReducedMotion) {
                var targetYaw = t * 0.32 + dragYaw + hoverX;
                var targetPitch = dragPitch + hoverY;
                toothRig.rotation.y += (targetYaw - toothRig.rotation.y) * 0.07;
                toothRig.rotation.x += (targetPitch - toothRig.rotation.x) * 0.07;
                toothRig.position.y = Math.sin(t * 1.35) * 0.08;
                ring1.rotation.z = 0.18 + t * 0.18;
                ring2.rotation.z = 0.42 - t * 0.13;
                ring3.rotation.z = -0.25 + t * 0.1;
            }
            renderer.render(scene, camera);
            if (!prefersReducedMotion) {
                requestAnimationFrame(animate);
            }
        }
        animate();
    }

    if (document.readyState === 'complete') {
        initTooth3D();
    } else {
        window.addEventListener('load', initTooth3D);
    }
})();
