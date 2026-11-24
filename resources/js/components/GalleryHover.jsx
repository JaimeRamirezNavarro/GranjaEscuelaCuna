import { useEffect, useRef, useState } from 'react';
import { AnimatePresence, motion, useSpring } from 'motion/react';

export default function GalleryHover({ photos = [] }) {
  const [active, setActive] = useState(null);
  const canHover = useRef(false);
  const springX = useSpring(0, { stiffness: 320, damping: 32, mass: 0.6 });
  const springY = useSpring(0, { stiffness: 320, damping: 32, mass: 0.6 });

  function jump(value, next) {
    if (typeof value.jump === 'function') value.jump(next);
    else value.set(next);
  }

  const OFFSET = 28;

  useEffect(() => {
    canHover.current = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  }, []);

  useEffect(() => {
    const hide = () => setActive(null);
    window.addEventListener('scroll', hide, { passive: true });
    return () => window.removeEventListener('scroll', hide);
  }, []);

  function show(photo, clientX, clientY) {
    if (!canHover.current) return;
    jump(springX, clientX + OFFSET);
    jump(springY, clientY + OFFSET);
    setActive(photo);
  }

  function move(event) {
    if (!canHover.current || !active) return;
    springX.set(event.clientX + OFFSET);
    springY.set(event.clientY + OFFSET);
  }

  return (
    <div
      className="gallery-grid grid grid-cols-2 md:grid-cols-4 md:grid-rows-3 md:aspect-[4/3] gap-4"
      onMouseMove={move}
      onMouseLeave={() => setActive(null)}
    >
      {photos.map((photo) => (
        <div
          key={photo.foto}
          className={`relative overflow-hidden aspect-square md:aspect-auto ${photo.cls || ''}`}
          data-img={`img/${photo.foto}`}
          tabIndex={0}
          role="button"
          aria-label="Ver foto ampliada"
          onMouseEnter={(event) => show(photo, event.clientX, event.clientY)}
          onFocus={(event) => {
            const rect = event.currentTarget.getBoundingClientRect();
            jump(springX, rect.left + rect.width / 2);
            jump(springY, rect.top + rect.height / 2);
            setActive(photo);
          }}
          onBlur={() => setActive(null)}
          onKeyDown={(event) => {
            if (event.key === 'Escape') setActive(null);
          }}
        >
          <img
            src={`img/${photo.foto}`}
            alt="Granja Escuela Cuna"
            className="w-full h-full object-cover"
            loading="lazy"
            decoding="async"
          />
        </div>
      ))}

      <AnimatePresence>
        {active && (
          <motion.div
            key="preview"
            className="gallery-preview"
            aria-hidden="true"
            style={{ x: springX, y: springY }}
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.18, ease: 'easeOut' }}
          >
            <div className="gallery-preview__inner">
              <img src={`img/${active.foto}`} alt="" decoding="async" />
            </div>
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
}
