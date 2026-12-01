import { useEffect, useState } from 'react';
import { toast } from 'sonner';
import {
    MOCK_CATEGORIES,
    MOCK_CURATORS,
    MOCK_EVENTS,
    type EventDraft,
    type EventStatus,
    type TourismEvent,
} from '@/lib/turismo67';

export type PanelRole = 'organizer' | 'curator' | 'admin';
export type Profile = 'visitor' | PanelRole;

export const profileAreaLabels: Record<PanelRole, string> = {
    organizer: 'Organizador',
    curator: 'Curador',
    admin: 'Admin',
};

export function useWelcomePage(
    auth?: { user: { id: number; name: string; role: PanelRole } | null },
    showOrganizerLogin = false,
    showOrganizerRegister = false,
) {
    const [events, setEvents] = useState(MOCK_EVENTS);
    const [curators, setCurators] = useState(MOCK_CURATORS);
    const [categories, setCategories] = useState(MOCK_CATEGORIES);
    const [profile, setProfile] = useState<Profile>(
        auth?.user?.role ?? 'visitor',
    );
    const [viewingAgenda, setViewingAgenda] = useState(false);
    const [accessOpen, setAccessOpen] = useState(
        showOrganizerLogin && !auth?.user,
    );
    const [registrationOpen, setRegistrationOpen] = useState(
        showOrganizerRegister && !auth?.user,
    );
    const [selectedEvent, setSelectedEvent] = useState<TourismEvent | null>(
        null,
    );
    const [eventForm, setEventForm] = useState<TourismEvent | null | undefined>(
        undefined,
    );
    const [curatorSection, setCuratorSection] = useState('queue');
    const [adminSection, setAdminSection] = useState('events');

    useEffect(() => {
        if (!auth?.user) return;
        setProfile(auth.user.role);
        setViewingAgenda(false);
        setAccessOpen(false);
        setRegistrationOpen(false);
    }, [auth?.user?.id, auth?.user?.role]);

    useEffect(() => {
        if (auth?.user) return;
        setProfile('visitor');
        setViewingAgenda(false);
        setAccessOpen(showOrganizerLogin);
        setRegistrationOpen(showOrganizerRegister);
    }, [auth?.user, showOrganizerLogin, showOrganizerRegister]);

    function openAccess() {
        setAccessOpen(true);
    }

    function saveEvent(draft: EventDraft, id?: number) {
        if (id) {
            setEvents((current) =>
                current.map((event) =>
                    event.id === id
                        ? {
                              ...event,
                              ...draft,
                              status: 'Pendente',
                              reviewedBy: undefined,
                              rejectionReason: undefined,
                          }
                        : event,
                ),
            );
            toast.success('Evento corrigido e enviado para nova análise.');
        } else {
            setEvents((current) => [
                {
                    ...draft,
                    id: Math.max(...current.map((event) => event.id)) + 1,
                    status: 'Pendente',
                },
                ...current,
            ]);
            toast.success('Evento enviado para análise da curadoria.');
        }
        setEventForm(undefined);
    }

    function setEventStatus(
        id: number,
        status: EventStatus,
        rejectionReason?: string,
        reviewedBy?: string,
    ) {
        setEvents((current) =>
            current.map((event) =>
                event.id === id
                    ? { ...event, status, rejectionReason, reviewedBy }
                    : event,
            ),
        );
    }

    function addCurator(name: string, email: string) {
        setCurators((current) => [
            ...current,
            {
                id: Math.max(...current.map((curator) => curator.id), 0) + 1,
                name,
                email,
                active: true,
            },
        ]);
        toast.success('Perfil de curador adicionado.');
    }

    function addCategory(name: string) {
        if (
            !name ||
            categories.some(
                (category) =>
                    category.toLocaleLowerCase('pt-BR') ===
                    name.toLocaleLowerCase('pt-BR'),
            )
        ) {
            toast.error('Essa categoria já existe ou não é válida.');
            return;
        }
        setCategories((current) => [...current, name]);
        toast.success('Categoria adicionada.');
    }

    return {
        events,
        curators,
        categories,
        setEvents,
        setCurators,
        setCategories,
        profile,
        setProfile,
        viewingAgenda,
        setViewingAgenda,
        accessOpen,
        setAccessOpen,
        registrationOpen,
        setRegistrationOpen,
        selectedEvent,
        setSelectedEvent,
        eventForm,
        setEventForm,
        curatorSection,
        setCuratorSection,
        adminSection,
        setAdminSection,
        openAccess,
        saveEvent,
        setEventStatus,
        addCurator,
        addCategory,
    };
}
