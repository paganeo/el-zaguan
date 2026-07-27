const menuHighlights = [
  {
    number: "01",
    title: "Filete San Bernardo",
    description:
      "Un corte generoso, marcado al carbón y servido al término perfecto. Una firma de la casa para verdaderos amantes de la carne.",
    note: "Especialidad de la parrilla",
  },
  {
    number: "02",
    title: "Churrasco nicaragüense",
    description:
      "Carne tierna y jugosa acompañada de sabores de la tierra: plátano maduro, papas asadas y el carácter de nuestra cocina.",
    note: "Un clásico de Granada",
  },
  {
    number: "03",
    title: "Costillas de cerdo",
    description:
      "Cocción paciente, exterior caramelizado y una textura que se desprende suavemente. Intensas, ahumadas, memorables.",
    note: "Favoritas de nuestros comensales",
  },
  {
    number: "04",
    title: "Ceviche & mar",
    description:
      "Una pausa fresca entre brasas: pesca, cítricos y notas vibrantes que celebran la despensa nicaragüense.",
    note: "Frescura local",
  },
  {
    number: "05",
    title: "Filete mignon",
    description:
      "Un corte suave y elegante, envuelto en tocino y llevado a la parrilla para lograr un centro jugoso y un exterior lleno de sabor.",
    note: "Elegancia al carbón",
  },
  {
    number: "06",
    title: "Cerdo al tamarindo",
    description:
      "El equilibrio de nuestra cocina: lomo de cerdo, notas agridulces de tamarindo y acompañamientos de inspiración nicaragüense.",
    note: "Dulce, ácido y ahumado",
  },
];

const details = [
  ["Dirección", "Costado este de la Catedral de Granada"],
  ["Horario", "Todos los días · 12:00 m. — 9:00 p. m."],
  ["Reservas", "+505 2552 2522 · +505 8886 6099"],
];

const tripadvisorUrl =
  "https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html";

const tripadvisorReviews = [
  {
    title: "Gran comida, sabores y servicio",
    author: "katie",
    location: "Somerset, Reino Unido",
    date: "Marzo de 2026",
    summary:
      "Después de recorrer Granada, encontró en El Zaguán una parada fantástica: una parrillada servida humeante, carnes al punto, maíz ahumado, papas y plátanos, junto con un ambiente auténtico y un servicio excelente.",
  },
  {
    title: "Las mejores costillas de la ciudad",
    author: "Gordon B",
    location: "Royal Tunbridge Wells, Reino Unido",
    date: "Enero de 2026",
    summary:
      "Destacó las costillas, la gastronomía nicaragüense y el cuidado del lugar. También valoró la ubicación, el conocimiento del equipo y la atención de Jacob.",
  },
  {
    title: "Filete increíble",
    author: "dark reviews",
    location: "La Plaine-Saint-Denis, Francia",
    date: "Agosto de 2025",
    summary:
      "Consideró el filete al carbón uno de los mejores de su viaje por Nicaragua. Celebró sus acompañamientos tradicionales —chorizo, queso, plátano, arroz y frijoles— y el excelente servicio.",
  },
];
const restaurantJsonLd = {
  "@context": "https://schema.org",
  "@type": "Restaurant",
  "@id": "https://el-zaguan-granada.fernando-velarde.chatgpt.site/#restaurant",
  name: "Restaurante El Zaguán",
  alternateName: "El Zaguán Granada",
  description:
    "Restaurante de carnes a la parrilla y cocina nicaragüense en una casa colonial junto a la Catedral de Granada, Nicaragua.",
  slogan: "El arte del fuego. El alma de Granada.",
  url: "https://el-zaguan-granada.fernando-velarde.chatgpt.site",
  image: [
    "https://el-zaguan-granada.fernando-velarde.chatgpt.site/og.png",
    "https://el-zaguan-granada.fernando-velarde.chatgpt.site/catedral-granada.jpg",
  ],
  telephone: "+505 2552 2522",
  priceRange: "$$–$$$",
  servesCuisine: [
    "Nicaragüense",
    "Latinoamericana",
    "Centroamericana",
    "Parrilla",
    "Carnes",
    "Mariscos",
  ],
  menu: "https://elzaguan.ola.click/products",
  acceptsReservations: true,
  foundingDate: "2001",
  address: {
    "@type": "PostalAddress",
    streetAddress: "Costado este de la Catedral de Granada",
    addressLocality: "Granada",
    addressRegion: "Granada",
    postalCode: "43000",
    addressCountry: "NI",
  },
  openingHoursSpecification: {
    "@type": "OpeningHoursSpecification",
    dayOfWeek: [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday",
    ],
    opens: "12:00",
    closes: "21:00",
  },
  contactPoint: [
    {
      "@type": "ContactPoint",
      telephone: "+505 2552 2522",
      contactType: "reservations",
      availableLanguage: ["es", "en"],
    },
    {
      "@type": "ContactPoint",
      telephone: "+505 8886 6099",
      contactType: "customer service",
      availableLanguage: ["es", "en"],
    },
  ],
  hasMap:
    "https://www.google.com/maps/search/?api=1&query=Restaurante+El+Zaguan+Granada+Nicaragua",
  sameAs: [
    "https://www.instagram.com/elzaguan_granada/",
    "https://www.facebook.com/ElZaguanNic",
    "https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html",
  ],
  potentialAction: {
    "@type": "OrderAction",
    target: "https://elzaguan.ola.click/products",
  },
};
export default function Home() {
  return (
    <>
      <script
        type="application/ld+json"
        dangerouslySetInnerHTML={{
          __html: JSON.stringify(restaurantJsonLd).replace(/</g, "\\u003c"),
        }}
      />
      <main>
      <header className="site-header">
        <a className="brand" href="#inicio" aria-label="El Zaguán, inicio">
          <span className="brand-mark">Z</span>
          <span className="brand-name">El Zaguán</span>
          <span className="brand-place">Granada · Nicaragua</span>
        </a>
        <nav aria-label="Navegación principal">
          <a href="#historia">Nuestra casa</a>
          <a href="#menu">La carta</a>
          <a href="#visitanos">Visítanos</a>
        </nav>
        <a className="header-cta" href="https://elzaguan.ola.click/products" target="_blank" rel="noreferrer">
          Ver menú <span aria-hidden="true">↗</span>
        </a>
      </header>

      <section className="hero" id="inicio">
        <div className="hero-photo" role="img" aria-label="Corte de carne asándose sobre una parrilla al fuego">
          <div className="hero-shade" />
        </div>
        <div className="hero-content">
          <p className="eyebrow">Parrilla nicaragüense · Desde 2001</p>
          <h1>
            El arte del fuego.
            <em>El alma de Granada.</em>
          </h1>
          <p className="hero-copy">
            Carnes seleccionadas, brasas encendidas y hospitalidad sincera en una
            casa colonial a un costado de la Catedral.
          </p>
          <div className="hero-actions">
            <a className="button button-light" href="https://elzaguan.ola.click/products" target="_blank" rel="noreferrer">
              Explorar la carta <span aria-hidden="true">↗</span>
            </a>
            <a className="text-link" href="tel:+50525522522">
              Reservar una mesa <span aria-hidden="true">→</span>
            </a>
          </div>
        </div>
        <div className="hero-badge" aria-label="Calificación 4.4 de 5 en Tripadvisor">
          <strong>4.4</strong>
          <span className="stars" aria-hidden="true">★★★★★</span>
          <small>1,800+ opiniones</small>
        </div>
        <a className="scroll-cue" href="#historia" aria-label="Descubrir nuestra historia">
          <span>Descubrir</span><i aria-hidden="true" />
        </a>
      </section>

      <section className="intro" id="historia">
        <div className="section-label"><span>01</span> Nuestra casa</div>
        <div className="intro-heading">
          <p className="kicker">Una mesa en el corazón de Granada</p>
          <h2>Donde el tiempo baja el ritmo y el fuego toma la palabra.</h2>
        </div>
        <div className="intro-copy">
          <p>
            El Zaguán es uno de esos lugares que pertenecen a su ciudad. Tras la
            fachada colonial, el patio, la vegetación y la parrilla a la vista crean
            una experiencia cálida, abierta y profundamente granadina.
          </p>
          <p>
            Nuestra cocina parte de un gesto elemental: elegir bien el producto,
            respetar sus tiempos y dejar que la brasa revele su mejor versión.
          </p>
          <a className="line-link" href="#menu">Conocer nuestra selección <span>→</span></a>
        </div>
      </section>

      <section className="markers" aria-label="El Zaguán en cifras">
        <div><strong>2001</strong><span>El comienzo de nuestra historia</span></div>
        <div><strong>1,800+</strong><span>Opiniones de viajeros</span></div>
        <div><strong>4.4 / 5</strong><span>Valoración en Tripadvisor</span></div>
        <div><strong>7 días</strong><span>Almuerzo y cena en Granada</span></div>
      </section>

      <section className="experience" aria-label="Experiencia El Zaguán">
        <div className="experience-image experience-image-main" role="img" aria-label="Mesa elegante preparada para una cena especial" />
        <div className="experience-card">
          <span className="quote-mark">“</span>
          <blockquote>
            Un clásico de Granada: carnes jugosas, ambiente acogedor y el sabor de
            una cocina hecha sin prisa.
          </blockquote>
          <div className="award-line">
            <span>Travellers’ Choice</span>
            <small>Entre el 10% mejor valorado en Tripadvisor</small>
          </div>
        </div>
        <div className="experience-image experience-image-detail" role="img" aria-label="Detalle de un corte de carne servido a la mesa" />
      </section>

      <section className="essence" id="experiencia">
        <div className="essence-heading">
          <div className="section-label"><span>02</span> La experiencia</div>
          <div>
            <p className="kicker">Tres formas de entender la mesa</p>
            <h2>Producto, fuego y hospitalidad.</h2>
          </div>
          <p>
            La experiencia El Zaguán empieza antes del primer bocado: el aroma de
            las brasas, el movimiento de la cocina y una casa colonial que invita a
            quedarse un poco más.
          </p>
        </div>
        <div className="essence-grid">
          <article>
            <span>01</span>
            <h3>La parrilla a la vista</h3>
            <p>El fuego forma parte del salón. Puedes ver cómo cada corte toma color, textura y carácter frente a las brasas.</p>
          </article>
          <article>
            <span>02</span>
            <h3>Sabores de Nicaragua</h3>
            <p>Plátano maduro, gallo pinto, yuca, cítricos y salsas de la casa acompañan una carta que mira con orgullo a su tierra.</p>
          </article>
          <article>
            <span>03</span>
            <h3>El gusto de recibir</h3>
            <p>Una mesa para dos, un almuerzo en familia o una celebración: el servicio atento convierte cada visita en un momento especial.</p>
          </article>
        </div>
        <div className="occasion-line">
          <span>Almuerzos tranquilos</span><i />
          <span>Cenas al fuego</span><i />
          <span>Familias & amigos</span><i />
          <span>Celebraciones privadas</span>
        </div>
      </section>

      <section className="menu-section" id="menu">
        <div className="menu-top">
          <div className="section-label section-label-light"><span>03</span> De la parrilla</div>
          <div>
            <p className="kicker kicker-copper">Nuestra selección</p>
            <h2>Sabores con carácter.</h2>
          </div>
          <p className="menu-intro">
            Una carta amplia con la brasa como protagonista y opciones de mar,
            pollo, cerdo y preparaciones vegetarianas.
          </p>
        </div>

        <div className="menu-list">
          {menuHighlights.map((item) => (
            <article className="menu-item" key={item.number}>
              <span className="menu-number">{item.number}</span>
              <div>
                <h3>{item.title}</h3>
                <p>{item.description}</p>
              </div>
              <span className="menu-note">{item.note}</span>
            </article>
          ))}
        </div>

        <div className="menu-footer">
          <p>La disponibilidad de platos y acompañamientos puede variar.</p>
          <a className="button button-copper" href="https://elzaguan.ola.click/products" target="_blank" rel="noreferrer">
            Ver menú completo <span aria-hidden="true">↗</span>
          </a>
        </div>
      </section>

      <section className="voices" aria-labelledby="opiniones-title">
        <div className="voices-intro">
          <div className="section-label"><span>04</span> Opiniones Tripadvisor</div>
          <p className="kicker">Viajeros que ya se sentaron a la mesa</p>
          <h2 id="opiniones-title">Experiencias reales, contadas por quienes nos visitan.</h2>
          <p>
            Seleccionamos opiniones recientes y detalladas que hablan de nuestros
            platos, el servicio y la atmósfera de El Zaguán.
          </p>
          <div className="tripadvisor-score" aria-label="Valoración de 4.4 sobre 5 en Tripadvisor">
            <strong>4.4</strong>
            <span><b aria-hidden="true">★★★★★</b> en Tripadvisor</span>
            <small>Más de 1,800 opiniones publicadas</small>
          </div>
          <a className="line-link" href={tripadvisorUrl} target="_blank" rel="noreferrer">
            Ver todas las opiniones <span>↗</span>
          </a>
          <small className="reviews-note">Textos resumidos fielmente para facilitar su lectura.</small>
        </div>
        <div className="voices-grid">
          {tripadvisorReviews.map((review) => (
            <article className="review-card" key={review.author}>
              <div className="review-topline">
                <div className="voice-stars" aria-label="Cinco de cinco estrellas">★★★★★</div>
                <time>{review.date}</time>
              </div>
              <h3>{review.title}</h3>
              <p className="review-summary">{review.summary}</p>
              <div className="review-footer">
                <div className="review-author">
                  <strong>{review.author}</strong>
                  <span>{review.location}</span>
                </div>
                <a href={tripadvisorUrl} target="_blank" rel="noreferrer" aria-label={`Ver la opinión de ${review.author} en Tripadvisor`}>
                  Ver en Tripadvisor <span aria-hidden="true">↗</span>
                </a>
              </div>
            </article>
          ))}
        </div>
      </section>
      <section className="visit" id="visitanos">
        <div className="visit-visual">
          <div className="visit-overlay" />
          <div className="location-pin"><span>Z</span></div>
          <div className="visit-caption">
            <p>Frente a la Catedral · A pasos del Parque Central</p>
            <a href="https://commons.wikimedia.org/wiki/File:Catedral_de_Granada,_Nicaragua.jpg" target="_blank" rel="noreferrer">Foto: Adalberto H. Vega · CC BY 2.0</a>
          </div>
        </div>
        <div className="visit-content">
          <div className="section-label"><span>05</span> Visítanos</div>
          <p className="kicker">Granada te trae. El Zaguán te recibe.</p>
          <h2>Tu mesa está cerca.</h2>
          <div className="details-list">
            {details.map(([label, value]) => (
              <div className="detail-row" key={label}>
                <span>{label}</span>
                <p>{value}</p>
              </div>
            ))}
          </div>
          <div className="visit-actions">
            <a className="button button-dark" href="https://www.google.com/maps/search/?api=1&query=Restaurante+El+Zaguan+Granada+Nicaragua" target="_blank" rel="noreferrer">
              Cómo llegar <span aria-hidden="true">↗</span>
            </a>
            <a className="line-link" href="tel:+50525522522">Llamar ahora <span>→</span></a>
          </div>
        </div>
      </section>

      <section className="closing">
        <p className="kicker kicker-copper">El fuego ya está encendido</p>
        <h2>Nos vemos en <em>El Zaguán.</em></h2>
        <a className="button button-light" href="https://elzaguan.ola.click/products" target="_blank" rel="noreferrer">
          Pedir en línea <span aria-hidden="true">↗</span>
        </a>
      </section>

      <footer>
        <a className="brand footer-brand" href="#inicio">
          <span className="brand-mark">Z</span>
          <span className="brand-name">El Zaguán</span>
          <span className="brand-place">Granada · Nicaragua</span>
        </a>
        <div className="footer-social">
          <a href="https://www.instagram.com/elzaguan_granada/" target="_blank" rel="noreferrer">Instagram ↗</a>
          <a href="https://www.facebook.com/ElZaguanNic" target="_blank" rel="noreferrer">Facebook ↗</a>
          <a href="https://www.tripadvisor.es/Restaurant_Review-g580113-d1148320-Reviews-Restaurante_El_Zaguan-Granada_Granada_Department.html" target="_blank" rel="noreferrer">Tripadvisor ↗</a>
        </div>
        <p>© {new Date().getFullYear()} Restaurante El Zaguán</p>
      </footer>
      </main>
    </>
  );
}
