import { createRoot } from 'react-dom/client';
import GalleryHover from './components/GalleryHover';
import SeasonSelector from './components/SeasonSelector';
import FaqAccordion from './components/FaqAccordion';

const registry = {
  gallery: GalleryHover,
  seasons: SeasonSelector,
  faq: FaqAccordion,
};

document.querySelectorAll('[data-react]').forEach((el) => {
  const Component = registry[el.dataset.react];
  if (!Component) return;

  let props = {};
  try {
    props = el.dataset.props ? JSON.parse(el.dataset.props) : {};
  } catch (error) {
    console.error('Props de React inválidos en', el.dataset.react, error);
    return;
  }

  createRoot(el).render(<Component {...props} />);
});
