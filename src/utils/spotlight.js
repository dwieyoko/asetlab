/**
 * Cursor-follow spotlight coordinate helper for .spotlight-card elements
 */
export function handleSpotlightMove(event) {
  const card = event.currentTarget;
  if (!card) return;
  const rect = card.getBoundingClientRect();
  const x = event.clientX - rect.left;
  const y = event.clientY - rect.top;
  card.style.setProperty('--mouse-x', `${x}px`);
  card.style.setProperty('--mouse-y', `${y}px`);
}
