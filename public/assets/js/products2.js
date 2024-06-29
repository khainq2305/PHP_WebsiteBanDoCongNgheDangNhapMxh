document.addEventListener('DOMContentLoaded', () => {
    const emblaNodes = document.querySelectorAll('.product2')

    emblaNodes.forEach((emblaNode) => {
        const viewportNode = emblaNode.querySelector('.product2__viewport')
        const prevBtn = emblaNode.querySelector('.product2__button--prev')
        const nextBtn = emblaNode.querySelector('.product2__button--next')
        const progressNode = emblaNode.querySelector('.product2__progress__bar')

        const OPTIONS = { dragFree: true, containScroll: 'trimSnaps' }

        const emblaApi = EmblaCarousel(viewportNode, OPTIONS)

        const addTogglePrevNextBtnsActive = (emblaApi, prevBtn, nextBtn) => {
            const togglePrevNextBtnsState = () => {
                if (emblaApi.canScrollPrev())
                    prevBtn.removeAttribute('disabled')
                else prevBtn.setAttribute('disabled', 'disabled')

                if (emblaApi.canScrollNext())
                    nextBtn.removeAttribute('disabled')
                else nextBtn.setAttribute('disabled', 'disabled')
            }

            emblaApi
                .on('select', togglePrevNextBtnsState)
                .on('init', togglePrevNextBtnsState)
                .on('reInit', togglePrevNextBtnsState)

            return () => {
                prevBtn.removeAttribute('disabled')
                nextBtn.removeAttribute('disabled')
            }
        }

        const addPrevNextBtnsClickHandlers = (emblaApi, prevBtn, nextBtn) => {
            const scrollPrev = () => {
                emblaApi.scrollPrev()
            }
            const scrollNext = () => {
                emblaApi.scrollNext()
            }
            prevBtn.addEventListener('click', scrollPrev, false)
            nextBtn.addEventListener('click', scrollNext, false)

            const removeTogglePrevNextBtnsActive = addTogglePrevNextBtnsActive(
                emblaApi,
                prevBtn,
                nextBtn
            )

            return () => {
                removeTogglePrevNextBtnsActive()
                prevBtn.removeEventListener('click', scrollPrev, false)
                nextBtn.removeEventListener('click', scrollNext, false)
            }
        }

        const setupProgressBar = (emblaApi, progressNode) => {
            const applyProgress = () => {
                const progress = Math.max(
                    0,
                    Math.min(1, emblaApi.scrollProgress())
                )
                progressNode.style.transform = `translate3d(${progress * 100}%,0px,0px)`
            }

            const removeProgress = () => {
                progressNode.removeAttribute('style')
            }

            return {
                applyProgress,
                removeProgress
            }
        }

        if (emblaApi) {
            const { applyProgress, removeProgress } = setupProgressBar(
                emblaApi,
                progressNode
            )

            const removePrevNextBtnsClickHandlers =
                addPrevNextBtnsClickHandlers(emblaApi, prevBtn, nextBtn)

            emblaApi
                .on('init', applyProgress)
                .on('reInit', applyProgress)
                .on('scroll', applyProgress)
                .on('slideFocus', applyProgress)
                .on('destroy', removeProgress)
                .on('destroy', removePrevNextBtnsClickHandlers)
        }
    })
})
