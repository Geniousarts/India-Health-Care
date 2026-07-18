(function() {
  // ── SCROLL PROGRESS BAR ──
  (function() {
    var bar = document.getElementById('scrollProgress');
    if (!bar) return;
    window.addEventListener('scroll', function() {
      var scrollTop = window.scrollY;
      var docHeight = document.documentElement.scrollHeight - window.innerHeight;
      var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      bar.style.width = progress + '%';
    });
  })();

  // ── READING PROGRESS (blog detail) ──
  (function() {
    var bar = document.getElementById('readingProgress');
    if (!bar) return;
    window.addEventListener('scroll', function() {
      var article = document.querySelector('.article-content');
      if (!article) return;
      var rect = article.getBoundingClientRect();
      var total = article.scrollHeight - window.innerHeight;
      var progress = total > 0 ? ((window.scrollY - rect.top + window.innerHeight) / (article.scrollHeight + rect.top)) * 100 : 0;
      bar.style.width = Math.min(Math.max(progress, 0), 100) + '%';
    });
  })();

  // ── NAV SCROLL ──
  var nav = document.querySelector('.portal-nav');
  if (nav) {
    window.addEventListener('scroll', function() {
      nav.classList.toggle('scrolled', window.scrollY > 40);
    });
    if (window.scrollY > 40) nav.classList.add('scrolled');
  }

  // ── MOBILE TOGGLE ──
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  var actions = document.querySelector('.nav-actions');
  if (toggle && links) {
    toggle.addEventListener('click', function() {
      links.classList.toggle('open');
      if (actions) actions.classList.toggle('mobile-show');
    });
  }

  // ── MOBILE DROPDOWN ──
  document.querySelectorAll('.nav-links > li > a').forEach(function(a) {
    var li = a.parentElement;
    var dd = li.querySelector('.dropdown');
    if (!dd) return;
    a.addEventListener('click', function(e) {
      if (window.innerWidth <= 991.98) {
        e.preventDefault();
        li.classList.toggle('open');
      }
    });
  });

  // ── SMOOTH SCROLL ──
  document.querySelectorAll('a[href^="#"]').forEach(function(a) {
    a.addEventListener('click', function(e) {
      var t = document.querySelector(a.getAttribute('href'));
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  // ── FADE-UP OBSERVER ──
  var fadeEls = document.querySelectorAll('.fade-up, .reveal-text, .reveal-scale, .stagger-children');
  if (fadeEls.length) {
    var obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(e) {
        if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.08 });
    fadeEls.forEach(function(el) { obs.observe(el); });
    window.__fadeObserver = obs;
  }

  // ── COUNTERS ──
  (function() {
    function countUp(el) {
      var target = +el.dataset.target;
      var dur = 2000, step = dur / 60;
      var curr = 0;
      var inc = target / (dur / step);
      var t = setInterval(function() {
        curr = Math.min(curr + inc, target);
        el.textContent = Math.floor(curr);
        if (curr >= target) {
          clearInterval(t);
          el.closest('.counter-val').classList.add('counted');
        }
      }, step);
    }
    var obs = new IntersectionObserver(function(entries) {
      entries.forEach(function(e) {
        if (e.isIntersecting) {
          e.target.querySelectorAll('.count-up').forEach(countUp);
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.3 });
    document.querySelectorAll('.counters-section, #counters').forEach(function(el) { obs.observe(el); });
  })();

  // ── FAQ ──
  document.querySelectorAll('.faq-q').forEach(function(q) {
    q.addEventListener('click', function() {
      var item = q.closest('.faq-item');
      if (item) item.classList.toggle('open');
    });
  });

  // ── TESTIMONIAL CAROUSEL ──
  (function() {
    var track = document.querySelector('.testimonial-track');
    if (!track) return;
    var cards = track.querySelectorAll('.testimonial-card');
    if (!cards.length) return;
    var current = 0;
    var prev = document.getElementById('testPrev');
    var next = document.getElementById('testNext');
    var dots = document.getElementById('testDots');
    function update() {
      var w = cards[0].getBoundingClientRect().width + 24;
      track.style.transform = 'translateX(-' + (current * w) + 'px)';
      if (dots) {
        dots.querySelectorAll('.dot').forEach(function(d, i) { d.classList.toggle('active', i === current); });
      }
    }
    if (prev) prev.addEventListener('click', function() { if (current > 0) { current--; update(); } });
    if (next) next.addEventListener('click', function() { if (current < cards.length - 1) { current++; update(); } });
    if (dots) {
      cards.forEach(function(_, i) {
        var dot = document.createElement('button');
        dot.className = 'dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Slide ' + (i+1));
        dot.addEventListener('click', function() { current = i; update(); });
        dots.appendChild(dot);
      });
    }
    window.addEventListener('resize', update);
  })();

  // ── SEARCH TABS ──
  document.querySelectorAll('.search-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {
      document.querySelectorAll('.search-tab').forEach(function(t) { t.classList.remove('active'); });
      tab.classList.add('active');
    });
  });

  // ── BACK TO TOP ──
  var backBtn = document.getElementById('backToTop');
  if (backBtn) {
    window.addEventListener('scroll', function() {
      backBtn.style.display = window.scrollY > 400 ? 'inline-flex' : 'none';
    });
    backBtn.addEventListener('click', function() { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  // ── BRANCH CAROUSEL AUTO ──
  (function() {
    var track = document.getElementById('branchTrack');
    var dots = document.getElementById('branchDots');
    var prev = document.getElementById('branchPrev');
    var next = document.getElementById('branchNext');
    if (!track) return;
    var slides = track.querySelectorAll('.branch-slide-new');
    if (!slides.length) return;
    var visible = Math.max(1, Math.floor(track.parentElement.offsetWidth / 280));
    var total = slides.length / 2;
    var current = 0;
    var autoTimer = null;
    function update(animate) {
      if (animate === false) track.style.transition = 'none';
      else track.style.transition = 'transform 0.5s cubic-bezier(0.25,0.46,0.45,0.94)';
      var perSlide = 280 + 20;
      track.style.transform = 'translateX(-' + (current * perSlide) + 'px)';
      if (animate === false) { void track.offsetHeight; track.style.transition = ''; }
      if (dots) {
        dots.querySelectorAll('.branch-dot').forEach(function(d, i) { d.classList.toggle('active', i === current % total); });
      }
    }
    function nextSlide() {
      current++;
      if (current >= total) {
        current = 0;
        update(false);
      } else { update(); }
    }
    function prevSlide() {
      current--;
      if (current < 0) current = total - 1;
      update();
    }
    if (next) next.addEventListener('click', function() { nextSlide(); resetAuto(); });
    if (prev) prev.addEventListener('click', function() { prevSlide(); resetAuto(); });
    if (dots) {
      for (var i = 0; i < total; i++) {
        var dot = document.createElement('button');
        dot.className = 'branch-dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Slide ' + (i+1));
        dot.addEventListener('click', function(idx) { return function() { current = idx; update(); resetAuto(); }; }(i));
        dots.appendChild(dot);
      }
    }
    function startAuto() {
      autoTimer = setInterval(nextSlide, 4000);
    }
    function resetAuto() {
      if (autoTimer) { clearInterval(autoTimer); startAuto(); }
    }
    startAuto();
    var wrap = track.closest('.branch-slider-wrap');
    if (wrap) {
      wrap.addEventListener('mouseenter', function() { if (autoTimer) clearInterval(autoTimer); autoTimer = null; });
      wrap.addEventListener('mouseleave', startAuto);
    }
    window.addEventListener('resize', function() {
      visible = Math.max(1, Math.floor(track.parentElement.offsetWidth / 280));
    });
  })();

  // ── GLOW ON HOVER ──
  document.querySelectorAll('.glow-on-hover').forEach(function(el) {
    el.addEventListener('mousemove', function(e) {
      var rect = el.getBoundingClientRect();
      var x = ((e.clientX - rect.left) / rect.width) * 100;
      var y = ((e.clientY - rect.top) / rect.height) * 100;
      el.style.setProperty('--mouse-x', x + '%');
      el.style.setProperty('--mouse-y', y + '%');
    });
  });

  // ── BLOG DYNAMIC RENDERING ──
  (function() {
    var blogGrid = document.getElementById('blogGrid');
    if (!blogGrid || typeof BLOG_POSTS === 'undefined') return;
    var featuredContainer = document.getElementById('blogFeatured');
    if (featuredContainer && BLOG_POSTS.length) {
      var f = BLOG_POSTS[0];
      featuredContainer.innerHTML = '<a href="blog-detail.html?slug=' + f.slug + '" class="blog-card-featured d-block text-decoration-none">' +
        '<div class="bg-img" style="background-image:url(' + f.img + ')"></div>' +
        '<div class="overlay"></div>' +
        '<div class="content">' +
        '<span class="blog-cat">' + f.category + '</span>' +
        '<h3>' + f.title + '</h3>' +
        '<p>' + f.excerpt + '</p>' +
        '<div class="d-flex align-items-center gap-3 mt-3" style="font-size:13px;color:rgba(255,255,255,0.6)">' +
        '<span><i class="bi bi-person me-1"></i>' + f.author + '</span>' +
        '<span><i class="bi bi-calendar3 me-1"></i>' + f.date + '</span>' +
        '<span><i class="bi bi-clock me-1"></i>' + f.readTime + '</span>' +
        '</div></div></a>';
    }
    BLOG_POSTS.forEach(function(post, idx) {
      if (idx === 0 && featuredContainer) return;
      var col = document.createElement('div');
      col.className = 'col-md-6 col-lg-4 fade-up';
      col.dataset.category = post.category;
      col.innerHTML = '<div class="blog-card">' +
        '<a href="blog-detail.html?slug=' + post.slug + '" class="blog-img"><img src="' + post.img + '" alt="' + post.title + '" /></a>' +
        '<div class="blog-body">' +
        '<span class="blog-category">' + post.category + '</span>' +
        '<a href="blog-detail.html?slug=' + post.slug + '" style="text-decoration:none;color:inherit">' +
        '<h5 class="blog-title">' + post.title + '</h5></a>' +
        '<p class="blog-excerpt">' + post.excerpt + '</p>' +
        '<div class="blog-meta"><span><i class="bi bi-person"></i> ' + post.author + '</span><span><i class="bi bi-calendar3"></i> ' + post.date + '</span></div>' +
        '</div></div>';
      blogGrid.appendChild(col);
    });
    // Observe newly-added fade-up elements that weren't present when the observer ran
    var fo = window.__fadeObserver;
    if (fo) {
      blogGrid.querySelectorAll('.fade-up:not(.visible)').forEach(function(el) { fo.observe(el); });
    } else {
      blogGrid.querySelectorAll('.fade-up').forEach(function(el) { el.classList.add('visible'); });
    }
  })();

  // ── BLOG CATEGORY FILTER ──
  document.querySelectorAll('[data-filter]').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var category = btn.dataset.filter;
      document.querySelectorAll('[data-filter]').forEach(function(b) { b.classList.remove('active'); });
      btn.classList.add('active');
      document.querySelectorAll('#blogGrid .blog-card, #blogGrid .fade-up').forEach(function(card) {
        var parent = card.closest('[data-category]') || card;
        var cat = parent.dataset.category;
        if (category === 'all' || cat === category) {
          parent.style.display = '';
          setTimeout(function() { parent.classList.add('visible'); }, 50);
        } else {
          parent.style.display = 'none';
        }
      });
    });
  });

  // ── BLOG DETAIL ──
  (function() {
    var articleContainer = document.querySelector('.article-content');
    if (!articleContainer) return;
    // Populate hero from URL slug
    var slug = new URLSearchParams(window.location.search).get('slug');
    if (slug && typeof BLOG_POSTS !== 'undefined') {
      var post = BLOG_POSTS.find(function(p) { return p.slug === slug; });
      if (post) {
        document.getElementById('heroCategory').textContent = post.category;
        document.getElementById('heroTitle').textContent = post.title;
        document.getElementById('heroExcerpt').textContent = post.excerpt;
        document.getElementById('heroAuthor').textContent = post.author;
        document.getElementById('heroDate').textContent = post.date;
        document.getElementById('heroReadTime').textContent = post.readTime;
      }
    }
    // Observe hero meta fade-up if observer exists
    var fo = window.__fadeObserver;
    if (fo) {
      document.querySelectorAll('.portal-hero .fade-up:not(.visible)').forEach(function(el) { fo.observe(el); });
    }
    // Build TOC
    var tocContainer = document.getElementById('articleToc');
    if (tocContainer) {
      var headings = articleContainer.querySelectorAll('h2, h3');
      if (headings.length) {
        headings.forEach(function(h, i) {
          var id = 'section-' + i;
          h.id = id;
          var link = document.createElement('a');
          link.className = 'toc-item' + (i === 0 ? ' active' : '');
          link.href = '#' + id;
          link.textContent = h.textContent;
          if (h.tagName === 'H3') link.style.paddingLeft = '24px';
          tocContainer.appendChild(link);
          link.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById(id).scrollIntoView({ behavior: 'smooth', block: 'start' });
          });
        });
        // Update active TOC on scroll
        window.addEventListener('scroll', function() {
          var scrollPos = window.scrollY + 120;
          var active = null;
          headings.forEach(function(h) {
            if (h.offsetTop <= scrollPos) active = h;
          });
          tocContainer.querySelectorAll('.toc-item').forEach(function(item) {
            item.classList.toggle('active', item.getAttribute('href') === '#' + (active ? active.id : ''));
          });
        });
      } else {
        var tocWidget = tocContainer.closest('.sidebar-widget');
        if (tocWidget) tocWidget.style.display = 'none';
      }
    }
    // Related articles from data
    var relatedContainer = document.getElementById('relatedArticles');
    if (relatedContainer && typeof BLOG_POSTS !== 'undefined') {
      var currentSlug = new URLSearchParams(window.location.search).get('slug');
      var related = BLOG_POSTS.filter(function(p) { return p.slug !== currentSlug; }).slice(0, 3);
      relatedContainer.innerHTML = '';
      related.forEach(function(p) {
        var div = document.createElement('div');
        div.className = 'related-article';
        div.innerHTML = '<a href="blog-detail.html?slug=' + p.slug + '" style="display:flex;gap:12px;text-decoration:none;color:inherit">' +
          '<img src="' + p.img + '" alt="' + p.title + '" />' +
          '<div><h6>' + p.title + '</h6>' +
          '<div class="meta"><i class="bi bi-person"></i> ' + p.author + ' · <i class="bi bi-calendar3"></i> ' + p.date + '</div></div></a>';
        relatedContainer.appendChild(div);
      });
    }
  })();

  // ── COPY LINK ──
  document.querySelectorAll('.copy-link-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      navigator.clipboard.writeText(window.location.href).then(function() {
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg"></i>';
        setTimeout(function() { btn.innerHTML = orig; }, 2000);
      });
    });
  });

  // ── SOCIAL SHARE ──
  document.querySelectorAll('[data-share]').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var platform = btn.dataset.share;
      var url = encodeURIComponent(window.location.href);
      var title = encodeURIComponent(document.title);
      var urls = {
        facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + url,
        twitter: 'https://twitter.com/intent/tweet?text=' + title + '&url=' + url,
        linkedin: 'https://www.linkedin.com/shareArticle?mini=true&url=' + url + '&title=' + title,
        whatsapp: 'https://api.whatsapp.com/send?text=' + title + '%20' + url
      };
      if (urls[platform]) window.open(urls[platform], '_blank', 'width=600,height=400');
    });
  });

})();