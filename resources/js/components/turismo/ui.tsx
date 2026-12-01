import {
    ArrowUpRight,
    Clock3,
    Compass,
    MapPin,
    Sparkles,
    X,
} from 'lucide-react';
import {
    formatEventDate,
    type EventStatus,
    type TourismEvent,
} from '@/lib/turismo67';

export const categoryColors: Record<string, string> = {
    Música: 'bg-[#f7e8d9] text-[#9a4e26]',
    Feiras: 'bg-[#e3eee5] text-[#416849]',
    Gastronomia: 'bg-[#f5e4d7] text-[#a75a29]',
    Exposição: 'bg-[#e8e4f2] text-[#665684]',
    Teatro: 'bg-[#f2e4e6] text-[#974f5d]',
    Dança: 'bg-[#f4ecd5] text-[#8c6b24]',
};

export const statusColors: Record<EventStatus, string> = {
    Pendente: 'bg-[#fff1d2] text-[#8a5a08]',
    Aprovado: 'bg-[#e1f1e7] text-[#2e6846]',
    Reprovado: 'bg-[#fbe6e3] text-[#a23f36]',
};

export function Logo({ onClick }: { onClick: () => void }) {
    return (
        <button
            type="button"
            className="group flex items-center gap-2.5 text-left"
            onClick={onClick}
            aria-label="Turismo67 — voltar à agenda"
        >
            <span className="relative flex size-10 items-center justify-center rounded-2xl bg-[#e16a43] text-white shadow-[0_8px_20px_-10px_#a74628] transition-transform group-hover:-rotate-6">
                <Compass size={23} strokeWidth={1.8} />
                <span className="absolute top-2 right-2 size-1.5 rounded-full bg-[#f2c46d]" />
            </span>
            <span className="leading-none">
                <span className="block text-[19px] font-semibold tracking-[-0.06em] text-[#17383a] dark:text-[#f3f0e5]">
                    turismo<span className="text-[#e16a43]">67</span>
                </span>
                <span className="mt-1 block text-[9px] font-semibold tracking-[0.2em] text-[#778584] uppercase dark:text-[#aebcb7]">
                    Campo Grande · MS
                </span>
            </span>
        </button>
    );
}

export function StatusBadge({ status }: { status: EventStatus }) {
    return (
        <span
            className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ${statusColors[status]}`}
        >
            <span className="size-1.5 rounded-full bg-current" />
            {status}
        </span>
    );
}

export function CategoryBadge({ category }: { category: string }) {
    return (
        <span
            className={`inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold ${categoryColors[category] ?? 'bg-stone-100 text-stone-600'}`}
        >
            {category}
        </span>
    );
}

export function EventCard({
    event,
    onSelect,
    featured = false,
}: {
    event: TourismEvent;
    onSelect: (event: TourismEvent) => void;
    featured?: boolean;
}) {
    return (
        <article className="group flex h-full flex-col overflow-hidden rounded-[20px] border border-[#eae8df] bg-white shadow-[0_8px_26px_-20px_rgba(27,54,49,0.35)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_38px_-22px_rgba(27,54,49,0.35)] dark:border-[#2b4744] dark:bg-[#173332]">
            <button
                type="button"
                onClick={() => onSelect(event)}
                className="relative block w-full overflow-hidden text-left"
                aria-label={`Ver detalhes: ${event.name}`}
            >
                <img
                    src={event.image}
                    alt=""
                    className={`w-full object-cover transition duration-700 group-hover:scale-[1.04] ${featured ? 'h-56' : 'h-48'}`}
                />
                <span className="absolute top-3 left-3 flex flex-col items-center rounded-xl bg-[#fffdf8] px-3 py-2 text-[#17383a] shadow-lg">
                    <span className="text-[9px] font-bold tracking-[0.13em] text-[#e16a43] uppercase">
                        {formatEventDate(event.date, {
                            month: 'short',
                        }).replace('.', '')}
                    </span>
                    <span className="text-xl leading-5 font-semibold">
                        {formatEventDate(event.date, { day: '2-digit' })}
                    </span>
                </span>
                {featured && (
                    <span className="absolute right-3 bottom-3 inline-flex items-center gap-1 rounded-full bg-[#17383a]/80 px-2.5 py-1 text-[10px] font-medium text-white backdrop-blur">
                        <Sparkles size={12} />
                        Destaque da semana
                    </span>
                )}
            </button>
            <div className="flex flex-1 flex-col p-4">
                <div className="flex items-center justify-between gap-2">
                    <CategoryBadge category={event.category} />
                    <span className="text-xs font-medium text-[#74817d] dark:text-[#b2c0ba]">
                        {event.ticketType === 'Gratuito'
                            ? 'Gratuito'
                            : `A partir de R$ ${event.price.toFixed(2).replace('.', ',')}`}
                    </span>
                </div>
                <button
                    type="button"
                    onClick={() => onSelect(event)}
                    className="mt-3 text-left text-[17px] leading-snug font-semibold tracking-[-0.035em] text-[#183638] transition-colors hover:text-[#cf5c39] dark:text-[#f3f0e5]"
                >
                    {event.name}
                </button>
                <div className="mt-2 flex items-center gap-1.5 text-xs text-[#74817d] dark:text-[#b2c0ba]">
                    <MapPin size={13} className="shrink-0 text-[#e16a43]" />
                    <span className="truncate">{event.venue}</span>
                </div>
                <div className="mt-auto flex items-center justify-between gap-3 pt-4">
                    <span className="flex items-center gap-1.5 text-xs font-medium text-[#425b57] dark:text-[#d1d8ce]">
                        <Clock3 size={13} />
                        {event.startTime}
                    </span>
                    <button
                        type="button"
                        onClick={() => onSelect(event)}
                        className="inline-flex items-center gap-1 text-xs font-semibold text-[#c65434] hover:text-[#873d28]"
                    >
                        Ver detalhes
                        <ArrowUpRight size={14} />
                    </button>
                </div>
            </div>
        </article>
    );
}

export function Modal({
    title,
    eyebrow,
    onClose,
    children,
    wide = false,
}: {
    title: string;
    eyebrow?: string;
    onClose: () => void;
    children: React.ReactNode;
    wide?: boolean;
}) {
    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#102626]/65 p-4 backdrop-blur-sm"
            onMouseDown={(event) => {
                if (event.target === event.currentTarget) onClose();
            }}
        >
            <section
                role="dialog"
                aria-modal="true"
                aria-label={title}
                className={`my-auto w-full rounded-[24px] border border-[#ebe8df] bg-[#fffdf8] p-5 shadow-2xl sm:p-7 dark:border-[#35504c] dark:bg-[#173332] ${wide ? 'max-w-3xl' : 'max-w-lg'}`}
            >
                <div className="mb-5 flex items-start justify-between gap-4">
                    <div>
                        {eyebrow && (
                            <p className="mb-1 text-[10px] font-bold tracking-[0.18em] text-[#d56340] uppercase">
                                {eyebrow}
                            </p>
                        )}
                        <h2 className="text-2xl font-semibold tracking-[-0.05em] text-[#183638] dark:text-[#f3f0e5]">
                            {title}
                        </h2>
                    </div>
                    <button
                        type="button"
                        onClick={onClose}
                        className="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#f2f0e9] text-[#385450] transition hover:bg-[#e6e2d9] dark:bg-[#284744] dark:text-[#e9e9dc]"
                        aria-label="Fechar"
                    >
                        <X size={17} />
                    </button>
                </div>
                {children}
            </section>
        </div>
    );
}
