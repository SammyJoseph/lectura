<x-filament-panels::page>
    @php
        $syllables = $this->getSyllablesData();
        $totalCount = count($syllables);
        $okCount = collect($syllables)->where('has_audio', true)->where('is_suspicious', false)->count();
        $suspiciousCount = collect($syllables)->where('is_suspicious', true)->count();
        $missingCount = collect($syllables)->where('has_audio', false)->count();
    @endphp

    <style>
        .audit-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .audit-kpi-card {
            background-color: var(--card-bg, #1e293b);
            border: 1px solid var(--card-border, #334155);
            border-radius: 0.75rem;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .light .audit-kpi-card, html:not(.dark) .audit-kpi-card {
            background-color: #ffffff;
            border-color: #e2e8f0;
        }
        .audit-kpi-title {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
        }
        html:not(.dark) .audit-kpi-title {
            color: #64748b;
        }
        .audit-kpi-value {
            font-size: 1.75rem;
            font-weight: 900;
            margin-top: 0.25rem;
            color: #f8fafc;
        }
        html:not(.dark) .audit-kpi-value {
            color: #0f172a;
        }

        .audit-banner {
            background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%);
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            color: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
        }
        .audit-banner-btn {
            background-color: #ffffff;
            color: #7c2d12;
            font-weight: 800;
            font-size: 0.875rem;
            padding: 0.65rem 1.25rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.15s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .audit-banner-btn:hover {
            background-color: #fff7ed;
            transform: translateY(-1px);
        }
        .audit-banner-btn:active {
            transform: scale(0.97);
        }

        .audit-filter-bar {
            background-color: var(--card-bg, #1e293b);
            border: 1px solid var(--card-border, #334155);
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        html:not(.dark) .audit-filter-bar {
            background-color: #ffffff;
            border-color: #e2e8f0;
        }
        .audit-input, .audit-select {
            background-color: #0f172a;
            border: 1px solid #334155;
            color: #f8fafc;
            border-radius: 0.5rem;
            padding: 0.5rem 0.85rem;
            font-size: 0.875rem;
            outline: none;
        }
        html:not(.dark) .audit-input, html:not(.dark) .audit-select {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }
        .audit-input:focus, .audit-select:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2);
        }

        .audit-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1rem;
        }
        .audit-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 0.75rem;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.2s ease;
        }
        html:not(.dark) .audit-card {
            background-color: #ffffff;
            border-color: #e2e8f0;
        }
        .audit-card:hover {
            border-color: #f59e0b;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .audit-card.is-active-card {
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.5) !important;
            background-color: rgba(245, 158, 11, 0.08) !important;
        }

        .audit-syllable-badge {
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 0.75rem;
            background-color: #78350f;
            color: #fef3c7;
            border: 2px solid #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 900;
            letter-spacing: 0.05em;
        }
        html:not(.dark) .audit-syllable-badge {
            background-color: #fef3c7;
            color: #78350f;
            border-color: #fde68a;
        }

        .audit-play-btn {
            background-color: #f59e0b;
            color: #ffffff;
            border: none;
            border-radius: 0.75rem;
            width: 2.75rem;
            height: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            transition: all 0.15s ease;
        }
        .audit-play-btn:hover {
            background-color: #d97706;
            transform: scale(1.06);
        }
        .audit-play-btn:active {
            transform: scale(0.94);
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .badge-ok {
            background-color: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        html:not(.dark) .badge-ok {
            background-color: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .badge-warn {
            background-color: rgba(244, 63, 94, 0.15);
            color: #fb7185;
            border: 1px solid rgba(244, 63, 94, 0.3);
        }
        html:not(.dark) .badge-warn {
            background-color: #fff1f2;
            color: #9f1239;
            border-color: #fecdd3;
        }
        .badge-lvl {
            background-color: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            border: 1px solid rgba(99, 102, 241, 0.3);
        }
        html:not(.dark) .badge-lvl {
            background-color: #eef2ff;
            color: #3730a3;
            border-color: #c7d2fe;
        }
    </style>

    {{-- 1. Resumen y Estado General --}}
    <div class="audit-kpi-grid">
        <div class="audit-kpi-card">
            <div>
                <div class="audit-kpi-title">Total en Silabario</div>
                <div class="audit-kpi-value">{{ $totalCount }}</div>
            </div>
            <div style="font-size: 1.75rem;">📖</div>
        </div>

        <div class="audit-kpi-card">
            <div>
                <div class="audit-kpi-title">Audios Listos (Normal)</div>
                <div class="audit-kpi-value" style="color: #10b981;">{{ $okCount }}</div>
            </div>
            <div style="font-size: 1.75rem;">✅</div>
        </div>

        <div class="audit-kpi-card">
            <div>
                <div class="audit-kpi-title">Largas / Sospechosas</div>
                <div class="audit-kpi-value" style="{{ $suspiciousCount > 0 ? 'color: #f43f5e;' : 'color: #94a3b8;' }}">
                    {{ $suspiciousCount }}
                </div>
            </div>
            <div style="font-size: 1.75rem;">⚠️</div>
        </div>

        <div class="audit-kpi-card">
            <div>
                <div class="audit-kpi-title">Audios Faltantes</div>
                <div class="audit-kpi-value" style="{{ $missingCount > 0 ? 'color: #f59e0b;' : 'color: #94a3b8;' }}">
                    {{ $missingCount }}
                </div>
            </div>
            <div style="font-size: 1.75rem;">❌</div>
        </div>
    </div>

    {{-- 2. Barra de Control Rápido y Ráfaga de Test --}}
    <div x-data="{
        isPlayingAll: false,
        currentIndex: 0,
        stepDelay: 750,
        stopPlayback() {
            this.isPlayingAll = false;
            this.currentIndex = 0;
            if (window._currentAuditAudio) {
                window._currentAuditAudio.pause();
                window._currentAuditAudio.currentTime = 0;
            }
            document.querySelectorAll('.audit-card').forEach(el => el.classList.remove('is-active-card'));
        },
        playNext() {
            if (!this.isPlayingAll) return;
            const cards = Array.from(document.querySelectorAll('.audit-card'));
            if (this.currentIndex >= cards.length) {
                this.stopPlayback();
                return;
            }

            document.querySelectorAll('.audit-card').forEach(el => el.classList.remove('is-active-card'));
            const currentCard = cards[this.currentIndex];
            currentCard.classList.add('is-active-card');
            currentCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            const audioUrl = currentCard.getAttribute('data-audio-url');
            if (audioUrl) {
                const audio = new Audio(audioUrl);
                window._currentAuditAudio = audio;
                audio.onended = () => {
                    this.currentIndex++;
                    setTimeout(() => this.playNext(), this.stepDelay);
                };
                audio.onerror = () => {
                    this.currentIndex++;
                    setTimeout(() => this.playNext(), this.stepDelay);
                };
                audio.play().catch(() => {
                    this.currentIndex++;
                    setTimeout(() => this.playNext(), this.stepDelay);
                });
            } else {
                this.currentIndex++;
                setTimeout(() => this.playNext(), this.stepDelay);
            }
        },
        startPlayback() {
            if (this.isPlayingAll) {
                this.stopPlayback();
                return;
            }
            this.isPlayingAll = true;
            this.currentIndex = 0;
            this.playNext();
        }
    }" class="audit-banner">
        <div>
            <h3 style="font-weight: 800; font-size: 1.15rem; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <span>▶</span> Modo de Testeo Rápido (Reproducción en Ráfaga)
            </h3>
            <p style="font-size: 0.85rem; color: #ffedd5; margin: 0.25rem 0 0 0;">
                Escucha todas las sílabas del listado de forma continua para verificar que no falle ninguna pronunciación en 2 minutos.
            </p>
        </div>

        <div>
            <button
                type="button"
                @click="startPlayback()"
                class="audit-banner-btn"
            >
                <template x-if="!isPlayingAll">
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem;">
                        <span>▶</span> Reproducir Silabario en Ráfaga
                    </span>
                </template>
                <template x-if="isPlayingAll">
                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; color: #dc2626;">
                        <span>⏹</span> Detener Reproducción
                    </span>
                </template>
            </button>
        </div>
    </div>

    {{-- 3. Filtros y Búsqueda --}}
    <div class="audit-filter-bar">
        <div style="flex: 1; min-width: 250px;">
            <input
                type="text"
                wire:model.live.debounce.250ms="search"
                placeholder="🔍 Buscar por sílaba, slug o palabra (ej: tie, lli, tierra, gallina)..."
                class="audit-input"
                style="width: 100%; box-sizing: border-box;"
            />
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
            <select wire:model.live="levelFilter" class="audit-select">
                <option value="all">Todos los niveles</option>
                <option value="1">Nivel 1 (Aventurero)</option>
                <option value="2">Nivel 2 (Palabras Mágicas)</option>
                <option value="3">Nivel 3 (Súper Palabras)</option>
            </select>

            <select wire:model.live="statusFilter" class="audit-select">
                <option value="all">Todos los estados</option>
                <option value="ok">Audios Normales (5-8 KB)</option>
                <option value="suspicious">⚠️ Sospechosas (> 8.5 KB)</option>
                <option value="missing">❌ Sin audio local</option>
            </select>
        </div>
    </div>

    {{-- 4. Cuadrícula de Sílabas --}}
    <div class="audit-grid" x-data="{
        playAudio(url) {
            const audio = new Audio(url);
            audio.play().catch(e => console.warn('Error audio:', e));
        }
    }">
        @forelse($syllables as $slug => $item)
            <div
                class="audit-card"
                data-slug="{{ $slug }}"
                data-audio-url="{{ $item['audio_url'] }}"
            >
                <div>
                    {{-- Cabecera de la ficha --}}
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.85rem;">
                            <div class="audit-syllable-badge">
                                {{ Str::upper($item['original']) }}
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 1.05rem; color: #f8fafc; display: flex; align-items: center; gap: 0.35rem;">
                                    <span style="color: inherit;">{{ $item['slug'] }}.mp3</span>
                                </div>
                                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 0.2rem;">
                                    Fonética: <code style="padding: 0.15rem 0.4rem; border-radius: 0.3rem; background-color: #334155; color: #f1f5f9; font-weight: 700;">{{ $item['phonetic'] }}</code>
                                </div>
                            </div>
                        </div>

                        {{-- Botón de Play Individual --}}
                        <button
                            type="button"
                            @click="playAudio('{{ $item['audio_url'] }}')"
                            class="audit-play-btn"
                            title="Escuchar audio"
                        >
                            <span style="font-size: 1.25rem;">🔊</span>
                        </button>
                    </div>

                    {{-- Badges de Estado y Nivel --}}
                    <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: 0.85rem;">
                        @if($item['is_suspicious'])
                            <span class="badge-pill badge-warn">
                                ⚠️ {{ $item['size_formatted'] }} (Largo)
                            </span>
                        @elseif($item['has_audio'])
                            <span class="badge-pill badge-ok">
                                ✅ {{ $item['size_formatted'] }}
                            </span>
                        @else
                            <span class="badge-pill" style="background-color: #334155; color: #cbd5e1;">
                                Sin audio
                            </span>
                        @endif

                        @foreach($item['levels'] as $lvl)
                            <span class="badge-pill badge-lvl">
                                Nivel {{ $lvl }}
                            </span>
                        @endforeach
                    </div>

                    {{-- Palabras donde aparece --}}
                    @if(!empty($item['words']))
                        <div style="margin-top: 0.65rem; font-size: 0.8rem; color: #94a3b8; line-height: 1.35;">
                            <strong style="color: #cbd5e1;">Palabras:</strong>
                            <span style="font-style: italic;">{{ implode(', ', array_slice($item['words'], 0, 5)) }}{{ count($item['words']) > 5 ? '...' : '' }}</span>
                        </div>
                    @endif
                </div>

                {{-- Formulario de Edición de Fonética Inline --}}
                @if($editingSlug === $slug)
                    <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid #334155;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; color: #cbd5e1; margin-bottom: 0.35rem;">
                            Ajustar texto fonético para síntesis:
                        </label>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input
                                type="text"
                                wire:model="editingPhonetic"
                                class="audit-input"
                                style="flex: 1; padding: 0.35rem 0.65rem; font-size: 0.8rem;"
                                placeholder="Ej: tié, yi, ser..."
                            />
                            <button
                                type="button"
                                wire:click="saveAndRegenerate('{{ $slug }}')"
                                style="background-color: #10b981; color: white; border: none; font-weight: 700; font-size: 0.75rem; padding: 0.45rem 0.75rem; border-radius: 0.5rem; cursor: pointer;"
                            >
                                Guardar
                            </button>
                            <button
                                type="button"
                                wire:click="cancelEdit"
                                style="background-color: #475569; color: #f1f5f9; border: none; font-size: 0.75rem; padding: 0.45rem 0.75rem; border-radius: 0.5rem; cursor: pointer;"
                            >
                                Cancelar
                            </button>
                        </div>
                    </div>
                @else
                    <div style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid rgba(148, 163, 184, 0.15); display: flex; align-items: center; justify-content: space-between; font-size: 0.8rem;">
                        <button
                            type="button"
                            wire:click="startEdit('{{ $slug }}', '{{ $item['phonetic'] }}')"
                            style="background: none; border: none; color: #f59e0b; font-weight: 700; cursor: pointer; padding: 0; display: inline-flex; align-items: center; gap: 0.25rem;"
                        >
                            ✏️ Ajustar fonética
                        </button>

                        <button
                            type="button"
                            wire:click="regenerateWithDefault('{{ $slug }}')"
                            wire:loading.attr="disabled"
                            style="background: none; border: none; color: #94a3b8; cursor: pointer; padding: 0; display: inline-flex; align-items: center; gap: 0.25rem;"
                            title="Regenerar con la fonética configurada en el sistema"
                        >
                            🔄 Regenerar
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <div style="grid-column: 1 / -1; padding: 2.5rem; text-align: center; background-color: #1e293b; border: 1px dashed #334155; border-radius: 0.75rem; color: #94a3b8;">
                No se encontraron sílabas que coincidan con los filtros aplicados.
            </div>
        @endforelse
    </div>
</x-filament-panels::page>
