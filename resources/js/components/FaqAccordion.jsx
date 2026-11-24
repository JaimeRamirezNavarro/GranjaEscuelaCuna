import { useState } from 'react';
import { AnimatePresence, motion } from 'motion/react';

export default function FaqAccordion({ items = [] }) {
  const [active, setActive] = useState(null);

  return (
    <div>
      {items.map((item, index) => (
        <div key={item.q} className="campo-faq">
          <button
            type="button"
            className="flex w-full items-start justify-between gap-6 py-5 text-left"
            aria-expanded={active === index}
            onClick={() => setActive(active === index ? null : index)}
          >
            <span className="text-lg font-extrabold text-primary-900">{item.q}</span>
            <i
              className={`bi bi-chevron-down text-primary-700 text-lg transition-transform duration-200 ${
                active === index ? 'rotate-180' : ''
              }`}
            ></i>
          </button>

          <AnimatePresence initial={false}>
            {active === index && (
              <motion.div
                key="content"
                className="overflow-hidden"
                initial={{ height: 0, opacity: 0 }}
                animate={{ height: 'auto', opacity: 1 }}
                exit={{ height: 0, opacity: 0 }}
                transition={{ duration: 0.2, ease: 'easeOut' }}
              >
                <div className="pb-6 text-base text-gray-700 leading-relaxed">{item.a}</div>
              </motion.div>
            )}
          </AnimatePresence>
        </div>
      ))}
    </div>
  );
}
