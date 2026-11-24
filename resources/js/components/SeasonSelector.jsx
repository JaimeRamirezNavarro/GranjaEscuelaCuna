import { useState } from 'react';
import { AnimatePresence, motion } from 'motion/react';

export default function SeasonSelector({ seasons = [], initial }) {
  const first = seasons[0]?.clave;
  const [active, setActive] = useState(initial || first);
  const season = seasons.find((item) => item.clave === active) || seasons[0];

  if (!season) return null;

  return (
    <>
      <div className="mt-10 flex gap-8" role="tablist" aria-label="Temporadas de campamento">
        {seasons.map((item) => (
          <button
            key={item.clave}
            type="button"
            role="tab"
            id={`tab-${item.clave}`}
            aria-controls={`panel-${item.clave}`}
            aria-selected={active === item.clave}
            onClick={() => setActive(item.clave)}
            className="campo-tab"
          >
            {item.nombre}
          </button>
        ))}
      </div>

      <AnimatePresence mode="wait">
        <motion.div
          key={season.clave}
          role="tabpanel"
          id={`panel-${season.clave}`}
          aria-labelledby={`tab-${season.clave}`}
          className="mt-10 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center"
          initial={{ opacity: 0, y: 8 }}
          animate={{ opacity: 1, y: 0 }}
          exit={{ opacity: 0, y: -8 }}
          transition={{ duration: 0.2, ease: 'easeOut' }}
        >
          <figure>
            <img
              src={season.foto}
              alt={season.alt}
              className="w-full aspect-square object-cover"
              loading="lazy"
              decoding="async"
            />
          </figure>
          <div>
            <h3 className="text-3xl font-extrabold text-primary-900">{season.titulo}</h3>
            <p className="mt-5 text-base sm:text-lg text-gray-700 max-w-lg">{season.texto}</p>
            <div className="campo-facts campo-facts--three campo-facts--compact mt-8">
              <div className="campo-fact">
                <strong className="text-primary-900">{season.duracion}</strong>
                <span>Duración</span>
              </div>
              <div className="campo-fact">
                <strong className="text-primary-900">{season.horario}</strong>
                <span>Horario base</span>
              </div>
              <div className="campo-fact">
                <strong className="text-primary-900">{season.precio}</strong>
                <span>Precio</span>
              </div>
            </div>
            <a href={season.url} className="campo-link mt-8 inline-block">
              Ver programa y fechas
            </a>
          </div>
        </motion.div>
      </AnimatePresence>
    </>
  );
}
