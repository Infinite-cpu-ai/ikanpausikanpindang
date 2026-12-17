import { createClient } from '@supabase/supabase-js';

const url = import.meta.env.VITE_SUPABASE_URL;
const anonKey = import.meta.env.VITE_SUPABASE_ANON_KEY;

export const isSupabaseConfigured = Boolean(url && anonKey);

/**
 * Browser client using the public anon key only. Laravel owns the session,
 * so Supabase tokens are never persisted in the browser.
 */
export const supabase = isSupabaseConfigured
    ? createClient(url, anonKey, {
          auth: { persistSession: false, autoRefreshToken: false, detectSessionInUrl: true, flowType: 'implicit' },
          realtime: { params: { eventsPerSecond: 10 } },
      })
    : null;
