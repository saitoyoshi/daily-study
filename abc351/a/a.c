#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
	int taka = 0;
	int t = 0;
	int aoki = 0;
	for (int i = 0; i < 9; i++) {
		scanf("%d",&t);
		taka += t;
	}
	for (int i = 0;i < 8; i++) {
		scanf("%d",&t);
		aoki += t;
	}
	printf("%d\n", taka-aoki+1);
  return 0;
}
